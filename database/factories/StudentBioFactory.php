<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentBio>
 */
class StudentBioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "student_id" => Student::first(),
            "former_p7_school" => fake()->word,
            "former_P7_school_address" => fake()->word,
            "student_category" => fake()->randomElement(['International','Local','Refugee']),
        ];
    }
}
