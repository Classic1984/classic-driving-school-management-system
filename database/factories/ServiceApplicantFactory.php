<?php

namespace Database\Factories;

use App\Models\ServiceApplicant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceApplicant>
 */
class ServiceApplicantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => fake()->unique()->numerify('080########'),
            'email' => fake()->optional()->safeEmail(),
            'date_of_birth' => fake()->date('Y-m-d', '-18 years'),
        ];
    }
}
