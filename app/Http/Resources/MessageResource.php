<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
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
            "sender_name" => $this->sender->name,
            "receiver_name" => $this->receiver->name,
            "chat_id" => $this->chat_id,
            "message_text" => $this->message_text,
            "read_at" => $this->read_at,
            "deleted" => $this->deleted,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at
        ];
    }
}
