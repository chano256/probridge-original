<?php

namespace Database\Factories;

use App\Models\AccreditedSchool;
use App\Models\Campus;
use App\Models\Faculty;
use App\Models\FacultyDepartment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Faculty>
 */
class FacultyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'accredited_school_id' => AccreditedSchool::inRandomOrder()->first()->id,
            'campus_id' => Campus::factory()->create()->id
        ];
    }

    public function withDepartments(): static
    {
        return $this->state(fn (array $attributes) => [
            //
        ])->afterCreating(function (Faculty $fac) {
            FacultyDepartment::factory()->withCourses()->create(['faculty_id' => $fac->id]);
        });
    }
}
