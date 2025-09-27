<?php

namespace Database\Factories;

use App\Models\HighSchool;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HighSchoolBio>
 */
class HighSchoolBioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "school_id" => HighSchool::factory()->create()->id,
            "school_type" => "Day",
            "School_gender" => "Boys",
            "religious_affiliation" => "Secular",
            "level" => "O",
            "population" =>"15-100",
            "description" => fake()->sentence,
            "no_of_s4_candidates" => "100-200",
            "no_of_s6_candidates" => "100 and above",
            "intake_number" => "500-1000",
            "lot_number" => "100-2000",
            "website" => null,
            "affiliated_body" => "Government"
        ];
    }
}
