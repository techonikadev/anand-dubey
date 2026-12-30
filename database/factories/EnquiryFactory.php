<?php

namespace Database\Factories;

use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enquiry>
 */
class EnquiryFactory extends Factory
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
            'email' => fake()->safeEmail(),
            'organisation' => fake()->optional()->company(),
            'topic' => fake()->randomElement(array_keys(Enquiry::TOPICS)),
            'message' => fake()->paragraph(),
            'read_at' => null,
        ];
    }

    /**
     * Indicate that the enquiry has already been read.
     */
    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => now(),
        ]);
    }
}
