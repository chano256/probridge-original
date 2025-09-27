<?php

namespace Database\Factories;

use App\Models\Scholarship;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScholarshipApplication>
 */
class ScholarshipApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id'=> Student::factory()->create()->id,
            'scholarship_id' => Scholarship::factory()->create()->id,
            'status' => "Under Review"   //""Awarded"
        ];
    }
}
