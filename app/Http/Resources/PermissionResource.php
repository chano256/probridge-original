<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermissionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        unset($request);
        return [
            "name" => $this->name,
            "group_name" => $this->group_name,
            "guard_name" =>  $this->guard_name
        ];
    }
}
