<?php

namespace Database\Factories;

use App\Models\ReligiousAffiliation;
use App\Models\SchoolSpeciality;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Agent>
 */
class AgentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user =  User::factory()->create(['user_types' => 'Agent']);
        return array_merge([
            "user_id" => $user->id,
            "speciality" => SchoolSpeciality::first()->name,
            'year_of_establishment' => 2020,
            "about" => $this->faker->sentence(),
            "religious_affiliation" => ReligiousAffiliation::first()->name,
            "national_id" => uniqid("CF"),
            "type" => fake()->randomElement(["Company","Private"]),
            "company_name" => fake()->word,
            "registration_number" => uniqid(00),
            "region" => fake()->randomElements(['Cental','North', 'South', 'East', 'West'], 2)
        ]);
    }

    public function withUser(): Factory
    {
        return $this->state(fn (array $attributes) => User::factory()->raw(['user_types' => 'Agent'])
        );
    }
}
