<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Band;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Song>
 */
class SongFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
        'title' => fake()->sentence(2),
        'album' => fake()->word(),
        'gender' => fake()->word(),
        'track_number' => fake()->numberBetween(1, 10),
        'release_date' => fake()->date(),
        'duration' => fake()->numberBetween(60000, 300000),
        'band_id' => Band::factory(),
        ];
    }
}
