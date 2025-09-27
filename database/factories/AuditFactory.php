<?php

namespace Database\Factories;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Audit>
 */
class AuditFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::factory()->create();

        return [
            'user_type' => null,
            'user_id' => $user->id,
            'event' => fake()->name,
            'auditable_type' => fake()->unique()->safeEmail,
            'auditable_id' => fake()->numberBetween(1, 100),
            'old_values' => null,
            'new_values' => null,
            'url' => fake()->url,
            'ip_address' => fake()->ipv4,
            'user_agent' => null,
            'tags' => null,
        ];
    }
}
