<?php

namespace Database\Factories;

use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Chat>
 */
class ChatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = University::factory()->create();
        return [
            "started_by" => $user->user_id
            //"isDeletable" => true
           // "deleted" => false
            //
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            "active" => false
        ]);
    }
}
