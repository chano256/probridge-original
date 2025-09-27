<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScholarshipOrganization>
 */
class ScholarshipOrganizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            //'primary_contact' => '256800001234',
            'category' => fake()->randomElement(['Scholarship','Bursary']),
            'mission' => fake()->sentence(),
            'vision' => fake()->sentence(),
            'about' => fake()->paragraph(),
            'secondary_contact' =>  '25678000123',
            //'map_link' =>  "nullableS|string",
            //"address" => "nullable|array",
            "postal_address" => "P.O BOX ".fake()->word(),
            "map_link" => fake()->sentence()
            
        ];
    }
}
