<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2, false),
            'value' => fake()->sentence(3),
            'label' => fake()->words(2, true),
            'group' => 'general',
            'type' => 'text',
            'sort_order' => fake()->numberBetween(1, 100),
        ];
    }
}
