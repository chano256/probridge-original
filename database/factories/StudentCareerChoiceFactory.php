<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Student;
use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentCareerChoice>
 */
class StudentCareerChoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $courses = Course::factory()->create();
        $university =  University::first();
        return [
            'student_id' => Student::factory()->create()->id,
            'university_id' => $university->id,
            'courses' => $courses->pluck('id')->toArray(),
        ];
    }
}
