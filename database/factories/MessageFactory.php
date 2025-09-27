<?php

namespace Database\Factories;

use App\Models\Chat;
use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sender = University::factory()->create();
        $receiver = University::factory()->create();
        $chat = Chat::factory()->create();

        return [
            "sender_id" => $sender->user_id,
            "receiver_id" => $receiver->user_id,
            "chat_id" => $chat->id,
            "message_text" => $this->faker->paragraph()
        ];
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            "read_at" => now(),
        ]);
    }
}
