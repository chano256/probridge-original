<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'active' => $this->active,
            'open_time' => $this->open_time,
            'close_time' => $this->close_time,
            'users_count' => $this->users_count,
            'permissions' => $this->roleHasPermissions->pluck('name'),
        ];
    }
}
