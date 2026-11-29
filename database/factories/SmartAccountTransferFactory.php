<?php

namespace Database\Factories;

use App\Models\SmartAccountTransfer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SmartAccountTransfer>
 */
class SmartAccountTransferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'from_account' => 'savings',
            'to_account' => 'operating',
            'amount' => fake()->randomFloat(2, 1000, 50000),
            'reason' => fake()->optional()->sentence(),
        ];
    }
}
