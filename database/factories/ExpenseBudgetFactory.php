<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\ExpenseBudget;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExpenseBudget>
 */
class ExpenseBudgetFactory extends Factory
{
    protected $model = ExpenseBudget::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(array_keys(Expense::categoryLabels())),
            'month' => now()->month,
            'year' => now()->year,
            'amount' => fake()->randomFloat(2, 10000, 500000),
            'created_by' => User::factory()->director(),
        ];
    }
}
