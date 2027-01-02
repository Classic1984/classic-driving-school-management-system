<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseBudget;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseManagementModuleTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category' => 'fuel_and_diesel',
            'amount' => 5000,
            'expense_date' => now()->toDateString(),
            'vendor' => 'Total Filling Station',
            'payment_method' => 'cash',
            'department' => 'fleet',
        ], $overrides);
    }

    public function test_storing_an_expense_generates_a_sequential_reference_number(): void
    {
        $director = User::factory()->director()->create();

        $this->actingAs($director)->post('/expenses', $this->payload(['expense_date' => '2027-01-15']));
        $this->actingAs($director)->post('/expenses', $this->payload(['expense_date' => '2027-01-20']));

        $year = \Illuminate\Support\Carbon::parse('2027-01-15')->year;
        $this->assertDatabaseHas('expenses', ['reference_number' => sprintf('CDS-EXP-%d-000001', $year)]);
        $this->assertDatabaseHas('expenses', ['reference_number' => sprintf('CDS-EXP-%d-000002', $year)]);
    }

    public function test_an_accountant_can_save_an_incomplete_expense_as_a_draft(): void
    {
        $accountant = User::factory()->accountant()->create();

        $response = $this->actingAs($accountant)->post('/expenses', [
            'category' => 'fuel_and_diesel',
            'amount' => 5000,
            'expense_date' => now()->toDateString(),
            'action' => 'draft',
        ]);

        $response->assertSessionHasNoErrors();

        $expense = Expense::sole();
        $this->assertSame('draft', $expense->status);
        $this->assertSame($accountant->id, $expense->requested_by);
    }

    public function test_an_accountant_can_edit_and_submit_their_own_draft(): void
    {
        $accountant = User::factory()->accountant()->create();
        $director = User::factory()->director()->create();
        $expense = Expense::factory()->create([
            'status' => 'draft',
            'requested_by' => $accountant->id,
            'vendor' => null,
            'payment_method' => null,
        ]);

        $response = $this->actingAs($accountant)->put("/expenses/{$expense->id}", $this->payload([
            'action' => 'submit',
        ]));

        $response->assertSessionHasNoErrors();

        $expense->refresh();
        $this->assertSame('pending', $expense->status);
    }

    public function test_an_accountant_cannot_edit_another_accountants_draft(): void
    {
        $accountant = User::factory()->accountant()->create();
        $otherAccountant = User::factory()->accountant()->create();
        $expense = Expense::factory()->create(['status' => 'draft', 'requested_by' => $otherAccountant->id]);

        $this->actingAs($accountant)->get("/expenses/{$expense->id}/edit")->assertForbidden();
        $this->actingAs($accountant)->put("/expenses/{$expense->id}", $this->payload())->assertForbidden();
    }

    public function test_an_accountant_cannot_edit_their_own_already_submitted_expense(): void
    {
        $accountant = User::factory()->accountant()->create();
        $expense = Expense::factory()->create(['status' => 'pending', 'requested_by' => $accountant->id]);

        $this->actingAs($accountant)->get("/expenses/{$expense->id}/edit")->assertForbidden();
    }

    public function test_a_director_can_edit_any_expense_regardless_of_status(): void
    {
        $director = User::factory()->director()->create();
        $expense = Expense::factory()->create(['status' => 'paid']);

        $this->actingAs($director)->get("/expenses/{$expense->id}/edit")->assertOk();
    }

    public function test_an_approved_expense_cannot_be_deleted(): void
    {
        $director = User::factory()->director()->create();
        $expense = Expense::factory()->approved()->create();

        $this->actingAs($director)->delete("/expenses/{$expense->id}")->assertStatus(422);
        $this->assertDatabaseHas('expenses', ['id' => $expense->id]);
    }

    public function test_a_paid_expense_cannot_be_deleted(): void
    {
        $director = User::factory()->director()->create();
        $expense = Expense::factory()->create(['status' => 'paid']);

        $this->actingAs($director)->delete("/expenses/{$expense->id}")->assertStatus(422);
        $this->assertDatabaseHas('expenses', ['id' => $expense->id]);
    }

    public function test_a_rejected_expense_can_still_be_deleted(): void
    {
        $director = User::factory()->director()->create();
        $expense = Expense::factory()->rejected()->create();

        $this->actingAs($director)->delete("/expenses/{$expense->id}")->assertRedirect('/expenses');
        $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
    }

    public function test_rejecting_a_pending_expense_requires_a_reason(): void
    {
        $director = User::factory()->director()->create();
        $expense = Expense::factory()->pending()->create();

        $this->actingAs($director)->patch("/expenses/{$expense->id}/reject", [])
            ->assertSessionHasErrors('rejection_reason');
    }

    public function test_an_expense_can_record_a_vehicle_and_department(): void
    {
        $director = User::factory()->director()->create();
        $vehicle = Vehicle::factory()->create();

        $this->actingAs($director)->post('/expenses', $this->payload([
            'category' => 'engine_repairs',
            'vehicle_id' => $vehicle->id,
            'department' => 'fleet',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('expenses', ['vehicle_id' => $vehicle->id, 'department' => 'fleet']);
    }

    // --- Budgets ---------------------------------------------------------

    public function test_director_only_can_view_and_set_budgets(): void
    {
        $director = User::factory()->director()->create();
        $accountant = User::factory()->accountant()->create();

        $this->actingAs($accountant)->get('/expenses/budgets')->assertForbidden();
        $this->actingAs($director)->get('/expenses/budgets')->assertOk();

        $this->actingAs($director)->post('/expenses/budgets', [
            'category' => 'fuel_and_diesel',
            'month' => now()->month,
            'year' => now()->year,
            'amount' => 100000,
        ])->assertRedirect();

        $this->assertDatabaseHas('expense_budgets', ['category' => 'fuel_and_diesel', 'amount' => 100000]);
    }

    public function test_budget_usage_is_computed_from_actual_and_committed_expenses(): void
    {
        ExpenseBudget::factory()->create(['category' => 'fuel_and_diesel', 'month' => now()->month, 'year' => now()->year, 'amount' => 100000]);
        Expense::factory()->create(['category' => 'fuel_and_diesel', 'status' => 'paid', 'amount' => 40000, 'expense_date' => now()->toDateString()]);
        Expense::factory()->pending()->create(['category' => 'fuel_and_diesel', 'amount' => 30000, 'expense_date' => now()->toDateString()]);

        $usage = ExpenseBudget::usageFor('fuel_and_diesel', now()->month, now()->year);

        $this->assertSame(40000.0, $usage['actual']);
        $this->assertSame(30000.0, $usage['committed']);
        $this->assertSame(30000.0, $usage['available']);
        $this->assertSame(70.0, $usage['percentage']);
        $this->assertSame('ok', $usage['level']);
    }

    public function test_approving_an_over_budget_pending_expense_requires_a_justification(): void
    {
        $director = User::factory()->director()->create();
        ExpenseBudget::factory()->create(['category' => 'fuel_and_diesel', 'month' => now()->month, 'year' => now()->year, 'amount' => 10000]);
        $expense = Expense::factory()->pending()->create(['category' => 'fuel_and_diesel', 'amount' => 15000, 'expense_date' => now()->toDateString()]);

        $this->actingAs($director)->patch("/expenses/{$expense->id}/approve", [])
            ->assertSessionHasErrors('budget_override_justification');

        $this->actingAs($director)->patch("/expenses/{$expense->id}/approve", [
            'budget_override_justification' => 'Urgent fleet repair, approved to avoid downtime.',
        ])->assertSessionHasNoErrors();

        $this->assertSame('approved', $expense->fresh()->status);
    }

    public function test_approving_a_within_budget_pending_expense_needs_no_justification(): void
    {
        $director = User::factory()->director()->create();
        ExpenseBudget::factory()->create(['category' => 'fuel_and_diesel', 'month' => now()->month, 'year' => now()->year, 'amount' => 100000]);
        $expense = Expense::factory()->pending()->create(['category' => 'fuel_and_diesel', 'amount' => 5000, 'expense_date' => now()->toDateString()]);

        $this->actingAs($director)->patch("/expenses/{$expense->id}/approve", [])
            ->assertSessionHasNoErrors();

        $this->assertSame('approved', $expense->fresh()->status);
    }
}
