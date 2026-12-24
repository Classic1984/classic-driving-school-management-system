<?php

namespace Database\Factories;

use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceApplication>
 */
class ServiceApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_applicant_id' => ServiceApplicant::factory(),
            'category' => 'drivers_license',
            'amount' => fake()->randomFloat(2, 1000, 50000),
            'status' => 'new_application',
            'application_date' => now()->toDateString(),
        ];
    }
}
