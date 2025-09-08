<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Suggestion>
 */
class SuggestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo' => $this->faker->sentence(3),
            'visualizacoes' => $this->faker->numberBetween(1000, 1000000),
            'youtube_id' => $this->faker->lexify('???????????'),
            'thumb' => $this->faker->imageUrl(),
            'youtube_url' => 'https://www.youtube.com/watch?v=' . $this->faker->lexify('???????????'),
            'status' => 'pending',
            'rejection_reason' => null,
        ];
    }

    /**
     * Indicate that the suggestion is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    /**
     * Indicate that the suggestion is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'rejection_reason' => $this->faker->sentence(),
        ]);
    }
}
