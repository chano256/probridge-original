<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\ScholarshipOrganization;
use App\Models\ScholarshipType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Scholarship>
 */
class ScholarshipFactory extends Factory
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
            'scholarship_type_id' => ScholarshipType::first()->id,
            'sponsoring_organization_id' => ScholarshipOrganization::factory()->create()->id,
            'available_slots' => fake()->numberBetween(1, 10000),
            'start_date' => fake()->dateTimeBetween('-30 years', '-15 years')->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween('-10 years')->format('Y-m-d'),
            'application_deadline' => fake()->date(),
            'total_scholarship_value' => fake()->numberBetween(1, 10000),
            'course_id' => Course::factory()->create()->id
        ];
    }
}
