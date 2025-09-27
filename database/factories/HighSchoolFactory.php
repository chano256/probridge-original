<?php

namespace Database\Factories;

use App\Models\HighSchool;
use App\Models\HighSchoolBio;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HighSchool>
 */
class HighSchoolFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_id" => User::factory()->create(["user_types" => "School"])->id,
            "motto" => fake()->word,
            "year_of_registration" => fake()->randomElement([1930, 1980, 2012, 2000, 2016, 2019, 2023]),
            'vision' => fake()->sentence(),
            'mission' => fake()->sentence(),
            'about_us' => fake()->sentence()
        ];
    }

     /**
     * Indicate that the model's email address should be unverified.
     */
    public function withBio($school_id): static
    {
        return $this->state(fn (array $attributes) => HighSchoolBio::factory()->raw(['school_id' => $school_id]));
    }
}
