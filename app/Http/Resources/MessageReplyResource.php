<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageReplyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "message_text" => $this->message->message_text,
            "replying_user_name" => $this->replyingUser->name,
            "reply_text" => $this->reply_text,
            "replied_at" => $this->created_at
        ];
    }
}
