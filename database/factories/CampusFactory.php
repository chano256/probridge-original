<?php

namespace Database\Factories;

use App\Models\Campus;
use App\Models\Faculty;
use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Campus>
 */
class CampusFactory extends Factory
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
            'university_id' => University::factory(['code' => fake()->word])->create()->id,
            'motto' => fake()->word,
            'description' => fake()->sentence(),
            'year_of_establishment' => fake()->year,
            'religious_affiliation' => fake()->randomElement(['Christian', 'Islamic', 'Secular']),
            'accreditation_status' => fake()->randomElement(['Chattered', 'Licensed']),
            'affiliated_body' => fake()->randomElement(['National', 'International']),
            'classification' => fake()->randomElement(['Public', 'Private']),
            'speciality' => fake()->randomElement(['General', 'Technical', 'Specialized']),
            'rank' => fake()->randomElement(['National', 'International']),
            'population' => fake()->numberBetween(10000, 1000000),
            'intake_number' => fake()->numberBetween(100, 1000),
            'lot_number' => fake()->numberBetween(100, 1000),
            'address' => fake()->address()
        ];
    }

    public function withFaculties(): static
    {
        return $this->state(fn (array $attributes) => [
            //
        ])->afterCreating(function (Campus $camp) {
            Faculty::factory()->withDepartments()->create(['campus_id' => $camp->id]);
        });
    }
}
