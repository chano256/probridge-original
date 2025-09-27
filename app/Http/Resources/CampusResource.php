<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampusResource extends JsonResource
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
            'university' => $this->university->only('id', 'name'),
            'motto' => $this->motto,
            'description' => $this->description,
            'year_of_establishment' => $this->year_of_establishment,
            'religious_affiliation' => $this->religious_affiliation,
            'accreditation_status' => $this->accreditation_status,
            'affiliated_body' => $this->affiliated_body,
            'classification' => $this->classification,
            'speciality' => $this->speciality,
            'rank' => $this->rank,
            'population' => $this->population,
            'intake_number' => $this->intake_number,
            'lot_number' => $this->lot_number,
            'address' => $this->address,
            'logo' => $this->logo,
        ];
    }
}
