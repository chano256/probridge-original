<?php

namespace Database\Factories;

use App\Models\FacultyDepartment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => "Medical Engineering Science",
            'department_id' => FacultyDepartment::factory()->create()->id,
            'level' => fake()->randomElement(['Diploma', 'Certificate', 'Degree', 'Post graduate', 'Under graduate']),
            'mode_of_study' => fake()->randomElement(['On Campus', 'Online', 'Research']),
            'Tuition' => fake()->numberBetween(1000000, 100000000),
            'offers_bursaries' => fake()->boolean(),
            'offers_scholarships' => fake()->boolean(),
            'scholarship_details' => fake()->sentence(),
            'bursary_details' => fake()->sentence(),
            'shortname' => substr(fake()->word(), 0, 10),
            'application_fee' => fake()->numberBetween(100, 100000)
        ];
    }
}
