<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\CertificateFeedback;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CertificateFeedback>
 */
class CertificateFeedbackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'certificate_id' => Certificate::factory(),
            'rating' => null,
            'comment' => null,
            'submitted_at' => null,
        ];
    }

    public function submitted(): static
    {
        return $this->state(fn () => [
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->sentence(),
            'submitted_at' => now(),
        ]);
    }
}
