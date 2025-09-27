<?php

namespace Database\Factories;

use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UniversityApplicationRequirement>
 */
class UniversityApplicationRequirementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "university_id" => University::factory()->create()->id,
            "grade_points" => $this->faker->numberBetween(0,10)
        ];
    }
}
