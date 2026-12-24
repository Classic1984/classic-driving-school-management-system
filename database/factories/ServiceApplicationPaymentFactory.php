<?php

namespace Database\Factories;

use App\Models\ServiceApplication;
use App\Models\ServiceApplicationPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceApplicationPayment>
 */
class ServiceApplicationPaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_application_id' => ServiceApplication::factory(),
            'amount' => fake()->randomFloat(2, 1000, 50000),
            'payment_method' => 'cash',
            'paid_at' => now()->toDateString(),
        ];
    }
}
