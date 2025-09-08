<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Music>
 */
class MusicFactory extends Factory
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
            'approved' => true,
        ];
    }
}
