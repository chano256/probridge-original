<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UniversityBioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "university_name" => $this->university->user->name,
            "religious_affiliation" => $this->religious_affiliation,
            "accreditation_status" => $this->accreditation_status,
            "affiliated_body" => $this->affiliated_body,
            "classification" => $this->classification,
            "speciality" => $this->speciality,
            "rank" =>  $this->rank,
            "number_of_faculties" => $this->number_of_faculties,
            "website" => $this->website
        ];
    }
}
