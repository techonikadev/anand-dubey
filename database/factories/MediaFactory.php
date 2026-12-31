<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(Media::TYPES),
            'outlet' => fake()->company(),
            'date_label' => fake()->monthName().' '.fake()->year(),
            'title' => fake()->sentence(6),
            'url' => fake()->url(),
            'image' => 'images/press/clean-india-journal.webp',
            'image_width' => 640,
            'image_height' => 800,
            'image_alt' => fake()->sentence(),
            'sort_order' => fake()->numberBetween(1, 100),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the story is hidden from the website.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
