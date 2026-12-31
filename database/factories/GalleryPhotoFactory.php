<?php

namespace Database\Factories;

use App\Models\GalleryPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryPhoto>
 */
class GalleryPhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image' => 'images/gallery/panel-speaker.webp',
            'alt' => fake()->sentence(),
            'caption' => fake()->words(4, true),
            'album' => fake()->randomElement(array_keys(GalleryPhoto::ALBUMS)),
            'show_on_home' => false,
            'sort_order' => fake()->numberBetween(1, 100),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the photo is hidden from the website.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the photo also appears in the home page carousel.
     */
    public function onHome(): static
    {
        return $this->state(fn (array $attributes) => [
            'show_on_home' => true,
        ]);
    }
}
