<?php

namespace Database\Factories;

use App\Models\Result;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Result>
 */
class ResultFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'point' => fake()->numberBetween(1, 100),
            'competition_id' => \App\Models\Competition::factory(),
            'user_id' => \App\Models\User::factory()
        ];
    }
}
