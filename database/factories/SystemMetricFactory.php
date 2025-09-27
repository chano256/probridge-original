<?php

namespace Database\Factories;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SystemMetric>
 */
class SystemMetricFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_id" => User::factory()->create()->id,
            "user_type" => fake()->randomElement(['Agent','University','School','Student']),
            "metric_owner" => fake()->randomElement(['Agent','University','School','Student']),
            "session_id" => uniqid("SESSION"),
            "metric_type" => fake()->randomElement(['totalLoginViews','sessionDuration','userEngagement','userFeedback','applicationSubmissionRate'])
        ];
    }
}
