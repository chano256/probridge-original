<?php

namespace Database\Factories;

use App\Models\District;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PrimarySevenResults>
 */
class PrimarySevenResultsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' =>6, //Student::factory()->create()->id,
            'aggregates' => fake()->randomElement(['1','2', '3', '4', '5']),
            "subjects" => fake()->randomElements(["name"=>"Math","grade"=>"2"],["name"=>"English","grade"=>"2"]),
            "division" => 2,
            "year" => now()->subYears(random_int(1,10))->format('Y'),
            "school_name" => fake()->sentence(),
            "district_id" => fake()->randomElement(District::pluck('id')->toArray()),
            "index_number" => uniqid("IND")
        ];
    }
}
