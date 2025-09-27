<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HighSchoolBioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "school_name" => $this->school->user->name,
            "school_type" => $this->school_type,
            "School_gender" =>  $this->School_gender,
            "religious_affiliation" => $this->religious_affiliation,
            "level" => $this->level,
            "population" => $this->population,
            "description" => $this->description,
            "no_of_s4_candidates" => $this->no_of_s4_candidates,
            "no_of_s6_candidates" => $this->no_of_s6_candidates,
            "intake_number" => $this->intake_number,
            "lot_number" => $this->lot_number,
            "website" => $this->website
        ];
    }
}
