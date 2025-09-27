<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Faculty;
use App\Models\FacultyDepartment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FacultyDepartment>
 */
class FacultyDepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'faculty_id' => Faculty::factory()->create()->id
        ];
    }

    public function withCourses(): static
    {
        return $this->state(fn (array $attributes) => [
            //
        ])->afterCreating(function (FacultyDepartment $fac) {
            Course::factory()->create(['department_id' =>  $fac->id]);
        });
    }
}
