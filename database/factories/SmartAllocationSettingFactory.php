<?php

namespace Database\Factories;

use App\Models\SmartAllocationSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SmartAllocationSetting>
 */
class SmartAllocationSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'operating_percentage' => 40,
            'savings_percentage' => 20,
            'projects_percentage' => 25,
            'personal_percentage' => 15,
            'effective_from' => now()->toDateString(),
        ];
    }
}
