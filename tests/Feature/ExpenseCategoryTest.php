<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/expenses/categories')->assertRedirect('/login');
    }

    public function test_non_directors_are_forbidden(): void
    {
        $accountant = User::factory()->accountant()->create();

        $this->actingAs($accountant)->get('/expenses/categories')->assertForbidden();
    }

    public function test_the_migration_seeded_the_full_taxonomy(): void
    {
        $this->assertSame(10, ExpenseCategory::groups()->count());
        $this->assertGreaterThan(90, ExpenseCategory::leaves()->count());

        $investmentReturn = ExpenseCategory::where('slug', 'investment_return')->firstOrFail();
        $this->assertTrue($investmentReturn->is_income);
        $this->assertFalse($investmentReturn->isGroup());
    }

    public function test_a_director_can_view_the_category_management_page(): void
    {
        $director = User::factory()->director()->create();

        $response = $this->actingAs($director)->get('/expenses/categories');

        $response->assertOk();
        $response->assertSee('Vehicle Operations & Maintenance');
        $response->assertSee('Fuel and diesel');
    }

    public function test_a_director_can_create_a_new_group(): void
    {
        $director = User::factory()->director()->create();

        $response = $this->actingAs($director)->post('/expenses/categories', [
            'name' => 'Pandemic Response',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('expense_categories', [
            'name' => 'Pandemic Response',
            'slug' => 'pandemic_response',
            'parent_id' => null,
        ]);
    }

    public function test_a_director_can_add_a_subcategory_to_an_existing_group(): void
    {
        $director = User::factory()->director()->create();
        $group = ExpenseCategory::groups()->first();

        $response = $this->actingAs($director)->post('/expenses/categories', [
            'parent_id' => $group->id,
            'name' => 'A Brand New Expense Type',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('expense_categories', [
            'name' => 'A Brand New Expense Type',
            'slug' => 'a_brand_new_expense_type',
            'parent_id' => $group->id,
            'is_income' => false,
        ]);
    }

    public function test_a_director_can_mark_a_new_subcategory_as_income(): void
    {
        $director = User::factory()->director()->create();
        $group = ExpenseCategory::groups()->first();

        $this->actingAs($director)->post('/expenses/categories', [
            'parent_id' => $group->id,
            'name' => 'Grant Income',
            'is_income' => '1',
        ]);

        $this->assertDatabaseHas('expense_categories', ['slug' => 'grant_income', 'is_income' => true]);
    }

    public function test_a_duplicate_name_is_given_a_unique_slug(): void
    {
        $director = User::factory()->director()->create();
        $group = ExpenseCategory::groups()->first();

        $this->actingAs($director)->post('/expenses/categories', ['parent_id' => $group->id, 'name' => 'Fuel and diesel']);

        $this->assertDatabaseHas('expense_categories', ['name' => 'Fuel and diesel', 'slug' => 'fuel_and_diesel_2']);
    }

    public function test_a_subcategorys_parent_must_be_an_existing_top_level_group(): void
    {
        $director = User::factory()->director()->create();
        $leaf = ExpenseCategory::leaves()->first();

        $response = $this->actingAs($director)->post('/expenses/categories', [
            'parent_id' => $leaf->id,
            'name' => 'Should Not Be Allowed',
        ]);

        $response->assertSessionHasErrors('parent_id');
        $this->assertDatabaseMissing('expense_categories', ['name' => 'Should Not Be Allowed']);
    }

    public function test_a_director_can_rename_a_category(): void
    {
        $director = User::factory()->director()->create();
        $leaf = ExpenseCategory::where('slug', 'fuel_and_diesel')->firstOrFail();

        $response = $this->actingAs($director)->patch("/expenses/categories/{$leaf->id}", [
            'name' => 'Petrol and diesel',
        ]);

        $response->assertRedirect();
        $leaf->refresh();
        $this->assertSame('Petrol and diesel', $leaf->name);
        // The slug (what historical expenses actually store) never changes on rename.
        $this->assertSame('fuel_and_diesel', $leaf->slug);
    }

    public function test_renaming_a_category_updates_how_past_expenses_display_it(): void
    {
        $director = User::factory()->director()->create();
        $leaf = ExpenseCategory::where('slug', 'fuel_and_diesel')->firstOrFail();
        Expense::factory()->create(['category' => 'fuel_and_diesel']);

        $this->actingAs($director)->patch("/expenses/categories/{$leaf->id}", ['name' => 'Petrol and diesel']);

        $this->assertSame('Petrol and diesel', Expense::categoryLabels()['fuel_and_diesel']);
    }

    public function test_a_director_can_deactivate_and_reactivate_a_subcategory(): void
    {
        $director = User::factory()->director()->create();
        $leaf = ExpenseCategory::where('slug', 'fuel_and_diesel')->firstOrFail();

        $this->actingAs($director)->patch("/expenses/categories/{$leaf->id}/toggle")->assertRedirect();
        $this->assertFalse($leaf->fresh()->is_active);

        $this->actingAs($director)->patch("/expenses/categories/{$leaf->id}/toggle")->assertRedirect();
        $this->assertTrue($leaf->fresh()->is_active);
    }

    public function test_deactivating_a_group_deactivates_its_subcategories_too(): void
    {
        $director = User::factory()->director()->create();
        $group = ExpenseCategory::where('slug', 'vehicle_operations_maintenance')->firstOrFail();

        $this->actingAs($director)->patch("/expenses/categories/{$group->id}/toggle");

        $this->assertFalse($group->fresh()->is_active);
        $this->assertSame(0, $group->children()->where('is_active', true)->count());
    }

    public function test_a_deactivated_category_can_no_longer_be_selected_for_a_new_expense(): void
    {
        $director = User::factory()->director()->create();
        $leaf = ExpenseCategory::where('slug', 'fuel_and_diesel')->firstOrFail();
        $leaf->update(['is_active' => false]);

        $response = $this->actingAs($director)->get('/expenses/create');
        $response->assertOk();
        $response->assertDontSee('Fuel and diesel');
    }

    public function test_a_deactivated_category_already_on_an_expense_still_shows_in_its_edit_form(): void
    {
        $director = User::factory()->director()->create();
        $leaf = ExpenseCategory::where('slug', 'fuel_and_diesel')->firstOrFail();
        $expense = Expense::factory()->create(['category' => 'fuel_and_diesel']);
        $leaf->update(['is_active' => false]);

        $response = $this->actingAs($director)->get("/expenses/{$expense->id}/edit");

        $response->assertOk();
        $response->assertSee('Fuel and diesel');
    }

    public function test_a_deactivated_categorys_historical_expenses_still_display_its_name(): void
    {
        $leaf = ExpenseCategory::where('slug', 'fuel_and_diesel')->firstOrFail();
        $leaf->update(['is_active' => false]);

        $this->assertSame('Fuel and diesel', Expense::categoryLabels()['fuel_and_diesel']);
    }
}
