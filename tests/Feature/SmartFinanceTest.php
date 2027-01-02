<?php

namespace Tests\Feature;

use App\Models\CorporateInvoice;
use App\Models\CorporatePayment;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\SmartAccountTransfer;
use App\Models\SmartAllocationSetting;
use App\Models\User;
use App\Services\SmartFinanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmartFinanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setAllocation(array $overrides = []): SmartAllocationSetting
    {
        return SmartAllocationSetting::factory()->create($overrides);
    }

    public function test_ensure_allocation_exists_creates_the_directors_chosen_starting_split(): void
    {
        $this->artisan('app:ensure-smart-finance-allocation-exists')->assertExitCode(0);

        $current = SmartAllocationSetting::current();

        $this->assertNotNull($current);
        $this->assertSame(50.0, (float) $current->operating_percentage);
        $this->assertSame(25.0, (float) $current->savings_percentage);
        $this->assertSame(15.0, (float) $current->projects_percentage);
        $this->assertSame(10.0, (float) $current->personal_percentage);
    }

    public function test_ensure_allocation_exists_never_overwrites_a_split_the_director_has_already_changed(): void
    {
        $this->setAllocation(['operating_percentage' => 70, 'savings_percentage' => 10, 'projects_percentage' => 10, 'personal_percentage' => 10]);

        $this->artisan('app:ensure-smart-finance-allocation-exists')->assertExitCode(0);

        $this->assertDatabaseCount('smart_allocation_settings', 1);
        $this->assertSame(70.0, (float) SmartAllocationSetting::current()->operating_percentage);
    }

    // --- Settings ---------------------------------------------------

    public function test_a_director_can_set_allocation_percentages(): void
    {
        $director = User::factory()->director()->create();

        $this->actingAs($director)->post(route('smart-finance.settings.store'), [
            'operating_percentage' => 40,
            'savings_percentage' => 20,
            'projects_percentage' => 25,
            'personal_percentage' => 15,
            'effective_from' => now()->toDateString(),
        ])->assertRedirect(route('smart-finance.settings.edit'));

        $this->assertDatabaseHas('smart_allocation_settings', [
            'operating_percentage' => 40,
            'savings_percentage' => 20,
            'projects_percentage' => 25,
            'personal_percentage' => 15,
            'created_by' => $director->id,
        ]);
    }

    public function test_percentages_that_do_not_add_up_to_100_are_rejected(): void
    {
        $director = User::factory()->director()->create();

        $this->actingAs($director)->post(route('smart-finance.settings.store'), [
            'operating_percentage' => 40,
            'savings_percentage' => 20,
            'projects_percentage' => 25,
            'personal_percentage' => 10,
            'effective_from' => now()->toDateString(),
        ])->assertSessionHasErrors('operating_percentage');

        $this->assertDatabaseCount('smart_allocation_settings', 0);
    }

    public function test_a_past_effective_date_is_rejected(): void
    {
        $director = User::factory()->director()->create();

        $this->actingAs($director)->post(route('smart-finance.settings.store'), [
            'operating_percentage' => 40,
            'savings_percentage' => 20,
            'projects_percentage' => 25,
            'personal_percentage' => 15,
            'effective_from' => now()->subDay()->toDateString(),
        ])->assertSessionHasErrors('effective_from');
    }

    public function test_non_directors_cannot_change_allocation_percentages(): void
    {
        $accountant = User::factory()->accountant()->create();
        $secretary = User::factory()->secretary()->create();

        $this->actingAs($accountant)->get(route('smart-finance.settings.edit'))->assertForbidden();
        $this->actingAs($secretary)->post(route('smart-finance.settings.store'), [
            'operating_percentage' => 40,
            'savings_percentage' => 20,
            'projects_percentage' => 25,
            'personal_percentage' => 15,
            'effective_from' => now()->toDateString(),
        ])->assertForbidden();
    }

    public function test_changing_the_split_does_not_retroactively_change_an_old_payments_allocation(): void
    {
        $this->setAllocation(['operating_percentage' => 40, 'savings_percentage' => 20, 'projects_percentage' => 25, 'personal_percentage' => 15, 'effective_from' => now()->subMonth()->toDateString()]);
        $oldPayment = Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->subWeek()->toDateString(), 'status' => 'paid']);

        // A new split, effective only from tomorrow.
        $this->setAllocation(['operating_percentage' => 10, 'savings_percentage' => 10, 'projects_percentage' => 10, 'personal_percentage' => 70, 'effective_from' => now()->addDay()->toDateString()]);

        $allocation = SmartFinanceService::allocationForAmount(100000, $oldPayment->payment_date);

        $this->assertSame(40000.0, $allocation['operating']);
        $this->assertSame(15000.0, $allocation['personal']);
    }

    // --- Balances -----------------------------------------------------

    public function test_a_paid_payment_is_allocated_across_the_four_accounts(): void
    {
        $this->setAllocation();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);

        $balances = SmartFinanceService::balances();

        $this->assertSame(40000.0, $balances['operating']['allocated']);
        $this->assertSame(20000.0, $balances['savings']['allocated']);
        $this->assertSame(25000.0, $balances['projects']['allocated']);
        $this->assertSame(15000.0, $balances['personal']['allocated']);
    }

    public function test_a_reversed_payment_is_not_allocated(): void
    {
        $this->setAllocation();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'refunded']);

        $balances = SmartFinanceService::balances();

        $this->assertSame(0.0, $balances['operating']['allocated']);
    }

    public function test_a_corporate_payment_is_also_allocated(): void
    {
        $this->setAllocation();
        $invoice = CorporateInvoice::factory()->create();
        CorporatePayment::create([
            'corporate_invoice_id' => $invoice->id,
            'amount' => 200000,
            'payment_method' => 'bank_transfer',
            'payment_date' => now()->toDateString(),
        ]);

        $balances = SmartFinanceService::balances();

        $this->assertSame(80000.0, $balances['operating']['allocated']);
    }

    public function test_a_paid_expense_reduces_its_accounts_available_balance(): void
    {
        $this->setAllocation();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);
        Expense::factory()->create(['category' => 'fuel_and_diesel', 'account' => 'operating', 'amount' => 10000, 'status' => 'paid']);

        $balances = SmartFinanceService::balances();

        $this->assertSame(10000.0, $balances['operating']['spent']);
        $this->assertSame(30000.0, $balances['operating']['available']);
    }

    public function test_an_investment_return_tops_up_its_account_instead_of_drawing_it_down(): void
    {
        $this->setAllocation();
        Expense::factory()->create(['category' => 'investment_return', 'account' => 'personal', 'amount' => 5000, 'status' => 'paid']);

        $balances = SmartFinanceService::balances();

        $this->assertSame(-5000.0, $balances['personal']['spent']);
        $this->assertSame(5000.0, $balances['personal']['available']);
    }

    public function test_an_unpaid_expense_does_not_affect_balances(): void
    {
        $this->setAllocation();
        Expense::factory()->pending()->create(['category' => 'fuel_and_diesel', 'account' => 'operating', 'amount' => 10000]);

        $balances = SmartFinanceService::balances();

        $this->assertSame(0.0, $balances['operating']['spent']);
    }

    // --- Period filter ----------------------------------------------------

    public function test_period_activity_only_counts_allocations_and_spending_within_the_period(): void
    {
        $this->setAllocation(['effective_from' => now()->subYear()->toDateString()]);
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->subMonths(2)->toDateString(), 'status' => 'paid']);
        Payment::factory()->create(['amount' => 50000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);
        Expense::factory()->create(['category' => 'fuel_and_diesel', 'account' => 'operating', 'amount' => 5000, 'status' => 'paid', 'expense_date' => now()->subMonths(2)->toDateString()]);

        $monthActivity = SmartFinanceService::periodActivity('month');

        // Only this month's ₦50,000 payment is allocated - the ₦100,000
        // payment and the ₦5,000 expense from two months ago drop out.
        $this->assertSame(20000.0, $monthActivity['operating']['allocated']);
        $this->assertSame(0.0, $monthActivity['operating']['spent']);
    }

    public function test_period_activity_does_not_affect_the_headline_available_balance(): void
    {
        $this->setAllocation(['effective_from' => now()->subYear()->toDateString()]);
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->subMonths(2)->toDateString(), 'status' => 'paid']);

        // The all-time running balance stays the same no matter which
        // period the Allocation Accounts list is being viewed under.
        $balances = SmartFinanceService::balances();

        $this->assertSame(40000.0, $balances['operating']['available']);
    }

    public function test_the_dashboard_defaults_to_this_month_and_accepts_a_period_query_param(): void
    {
        $this->setAllocation();
        $director = User::factory()->director()->create();

        $this->actingAs($director)->get(route('smart-finance.index'))->assertOk()->assertSee('This Month');
        $this->actingAs($director)->get(route('smart-finance.index', ['period' => 'year']))->assertOk()->assertSee('This Year');
        $this->actingAs($director)->get(route('smart-finance.index', ['period' => 'not-a-real-period']))->assertOk()->assertSee('This Month');
    }

    // --- Enforcement ----------------------------------------------------

    public function test_without_any_allocation_configured_expenses_are_never_blocked(): void
    {
        $director = User::factory()->director()->create();

        $this->actingAs($director)->post(route('expenses.store'), [
            'category' => 'fuel_and_diesel',
            'account' => 'operating',
            'amount' => 1000000,
            'expense_date' => now()->toDateString(),
            'vendor' => 'Total Filling Station',
            'payment_method' => 'cash',
            'department' => 'administration',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('expenses', ['category' => 'fuel_and_diesel', 'amount' => 1000000, 'status' => 'paid']);
    }

    public function test_a_directors_direct_expense_is_blocked_if_it_would_overdraw_its_account(): void
    {
        $this->setAllocation();
        $director = User::factory()->director()->create();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);
        // Operating available: ₦40,000.

        $this->actingAs($director)->post(route('expenses.store'), [
            'category' => 'fuel_and_diesel',
            'account' => 'operating',
            'amount' => 50000,
            'expense_date' => now()->toDateString(),
            'vendor' => 'Total Filling Station',
            'payment_method' => 'cash',
            'department' => 'administration',
        ])->assertSessionHasErrors('amount');

        $this->assertDatabaseMissing('expenses', ['category' => 'fuel_and_diesel', 'amount' => 50000]);
    }

    public function test_a_directors_direct_expense_within_the_available_balance_succeeds(): void
    {
        $this->setAllocation();
        $director = User::factory()->director()->create();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);

        $this->actingAs($director)->post(route('expenses.store'), [
            'category' => 'fuel_and_diesel',
            'account' => 'operating',
            'amount' => 30000,
            'expense_date' => now()->toDateString(),
            'vendor' => 'Total Filling Station',
            'payment_method' => 'cash',
            'department' => 'administration',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('expenses', ['category' => 'fuel_and_diesel', 'amount' => 30000, 'status' => 'paid']);
    }

    public function test_an_investment_return_is_never_blocked_regardless_of_balance(): void
    {
        $this->setAllocation();
        $director = User::factory()->director()->create();

        $this->actingAs($director)->post(route('expenses.store'), [
            'category' => 'investment_return',
            'account' => 'personal',
            'amount' => 500000,
            'expense_date' => now()->toDateString(),
            'vendor' => 'First Trust Bank',
            'payment_method' => 'bank_transfer',
            'department' => 'finance',
        ])->assertSessionHasNoErrors();
    }

    public function test_paying_an_approved_expense_is_blocked_if_it_would_overdraw_its_account(): void
    {
        $this->setAllocation();
        $director = User::factory()->director()->create();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);
        $expense = Expense::factory()->approved()->create(['category' => 'fuel_and_diesel', 'account' => 'operating', 'amount' => 50000]);

        $this->actingAs($director)->patch(route('expenses.pay', $expense))
            ->assertSessionHasErrors();

        $this->assertDatabaseHas('expenses', ['id' => $expense->id, 'status' => 'approved']);
    }

    public function test_paying_an_approved_expense_within_balance_succeeds(): void
    {
        $this->setAllocation();
        $director = User::factory()->director()->create();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);
        $expense = Expense::factory()->approved()->create(['category' => 'fuel_and_diesel', 'account' => 'operating', 'amount' => 30000]);

        $this->actingAs($director)->patch(route('expenses.pay', $expense))
            ->assertRedirect(route('expenses.index'));

        $this->assertDatabaseHas('expenses', ['id' => $expense->id, 'status' => 'paid']);
    }

    // --- Dashboard access ------------------------------------------------

    public function test_director_and_accountant_can_view_the_dashboard(): void
    {
        $director = User::factory()->director()->create();
        $accountant = User::factory()->accountant()->create();

        $this->actingAs($director)->get(route('smart-finance.index'))->assertOk();
        $this->actingAs($accountant)->get(route('smart-finance.index'))->assertOk();
    }

    public function test_a_secretary_cannot_view_the_dashboard(): void
    {
        $secretary = User::factory()->secretary()->create();

        $this->actingAs($secretary)->get(route('smart-finance.index'))->assertForbidden();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('smart-finance.index'))->assertRedirect('/login');
        $this->get(route('smart-finance.settings.edit'))->assertRedirect('/login');
    }

    public function test_an_account_drill_down_shows_its_transaction_history(): void
    {
        $this->setAllocation();
        $director = User::factory()->director()->create();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);
        Expense::factory()->create(['category' => 'fuel_and_diesel', 'account' => 'operating', 'amount' => 10000, 'status' => 'paid']);

        $response = $this->actingAs($director)->get(route('smart-finance.show', 'operating'));

        $response->assertOk();
        $response->assertSee('Fuel and diesel');
    }

    // --- Transfers --------------------------------------------------

    public function test_a_director_can_transfer_money_between_accounts(): void
    {
        $this->setAllocation();
        $director = User::factory()->director()->create();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);
        // Savings available: ₦20,000.

        $this->actingAs($director)->post(route('smart-finance.transfer.store'), [
            'from_account' => 'savings',
            'to_account' => 'operating',
            'amount' => 5000,
            'reason' => 'Covering fuel shortfall',
        ])->assertRedirect(route('smart-finance.index'));

        $this->assertDatabaseHas('smart_account_transfers', [
            'from_account' => 'savings',
            'to_account' => 'operating',
            'amount' => 5000,
            'reason' => 'Covering fuel shortfall',
            'created_by' => $director->id,
        ]);

        $balances = SmartFinanceService::balances();
        $this->assertSame(15000.0, $balances['savings']['available']);
        $this->assertSame(45000.0, $balances['operating']['available']);
    }

    public function test_a_transfer_is_blocked_if_the_source_account_cannot_afford_it(): void
    {
        $this->setAllocation();
        $director = User::factory()->director()->create();
        Payment::factory()->create(['amount' => 100000, 'payment_date' => now()->toDateString(), 'status' => 'paid']);
        // Savings available: ₦20,000.

        $this->actingAs($director)->post(route('smart-finance.transfer.store'), [
            'from_account' => 'savings',
            'to_account' => 'operating',
            'amount' => 25000,
        ])->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('smart_account_transfers', 0);
    }

    public function test_a_transfer_cannot_target_the_same_account_it_came_from(): void
    {
        $director = User::factory()->director()->create();

        $this->actingAs($director)->post(route('smart-finance.transfer.store'), [
            'from_account' => 'operating',
            'to_account' => 'operating',
            'amount' => 1000,
        ])->assertSessionHasErrors('to_account');
    }

    public function test_non_directors_cannot_record_a_transfer(): void
    {
        $accountant = User::factory()->accountant()->create();

        $this->actingAs($accountant)->get(route('smart-finance.transfer.create'))->assertForbidden();
        $this->actingAs($accountant)->post(route('smart-finance.transfer.store'), [
            'from_account' => 'savings',
            'to_account' => 'operating',
            'amount' => 1000,
        ])->assertForbidden();
    }

    public function test_a_transfer_shows_up_in_both_accounts_transaction_history(): void
    {
        $director = User::factory()->director()->create();
        SmartAccountTransfer::factory()->create([
            'from_account' => 'savings',
            'to_account' => 'operating',
            'amount' => 7500,
            'reason' => 'Fuel shortfall',
            'created_by' => $director->id,
        ]);

        $fromHistory = SmartFinanceService::transactionsFor('savings');
        $toHistory = SmartFinanceService::transactionsFor('operating');

        $this->assertTrue($fromHistory->contains(fn (array $row) => $row['type'] === 'transfer' && $row['amount'] === -7500.0));
        $this->assertTrue($toHistory->contains(fn (array $row) => $row['type'] === 'transfer' && $row['amount'] === 7500.0));
    }
}
