<?php

namespace Database\Factories;

use App\Models\UniversityCode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UniversityRank>
 */
class UniversityRankFactory extends Factory
{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $code = UniversityCode::factory()->create();
        return [
            'code' => $code->id,
            'rank' => fake()->numberBetween(200,1000)
        ];
    }
}
