<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\StudentBio;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_id" => auth()->user()->id ?? User::factory()->create(['user_types' => 'Student'])->id
        ];
    }

     /**
    * Indicate that the model's email address should be unverified.
    */
    public function bio(): static
    {
        return $this->state(fn (array $attributes) => [
            //
        ])->afterCreating(function (Student $stud) {
            StudentBio::factory()->create(['student_id' => $stud->id]);
        });
    }
}
