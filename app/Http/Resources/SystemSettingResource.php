<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SystemSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "email" => $this->email,
            'phone_number' => $this->phone_number,
            'display_name' => $this->display_name,
            'whatsapp_number' => $this->whatsapp_number,
            'about_us' => $this->about_us,
            'mission' => $this->mission,
            'vision' => $this->vision,
        ];
    }
}
