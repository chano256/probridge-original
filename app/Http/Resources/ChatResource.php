<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatResource extends JsonResource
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
            "messages" => $this->messages,
            "started_by" => $this->owner->name,
            "isDeletable" => $this->isDeletable,
            "deleted" => $this->deleted,
            "active" => $this->active
        ];
    }
}
