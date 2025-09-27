<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScholarshipOrganizationResource extends JsonResource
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
            'primary_contact' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,
            'category' => $this->category,
            'mission' => $this->mission,
            'vision' => $this->vision,
            'about_us' => $this->about,
            'secondary_contact' =>  $this->secondary_contact,
            'map_link' =>  $this->map_link,
            "address" => $this->address,
            "postal_address" => $this->postal_address
        ];
    }
}
