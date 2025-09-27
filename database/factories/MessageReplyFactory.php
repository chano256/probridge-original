<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MessageReply>
 */
class MessageReplyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $message = Message::factory()->create();
        $user = University::factory()->create();
        return [
            "message_id" => $message->id,
            "replying_user" => $user->id,
            "reply_text" => $this->faker->paragraph()
        ];
    }
}
