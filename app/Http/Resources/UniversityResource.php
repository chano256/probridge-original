<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UniversityResource extends JsonResource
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
            'user' => $this->user->only("id", "email", "name", "current_address", "home_address"),
            'code' => $this->code,
            'year_of_establishment' => $this->year_of_establishment,
            'registration_number' => $this->registration_number,
            'status' => $this->status,
            'mission' => $this->mission,
            "vision" => $this->vision,
            "about_us" => $this->about_us,
            'bio' => $this->bio ? $this->bio->only(
                "religious_affiliation",
                "accreditation_status",
                "affiliated_body",
                "classification",
                "speciality",
                "rank",
                "number_of_faculties",
                "website"
            ) : [],
            "courses" => $this->faculty->each->course,
            'wallpaper' => $this->user->wallpaper ? Storage::url($this->user->wallpaper) : null,
            'logo' => $this->user->photo ? Storage::url($this->user->photo) : null,
            "faculties" => $this->faculty->map(function ($fac) {
                return [
                    'id' => $fac->id,
                    'accredited_school' => $fac->accreditedSchool->name,
                    'campus' => $fac->campus->name
                ];
            }),
            'latitude' =>  $this->latitude,
            'longitude' => $this->longitude,
            'motto' => $this->motto,
            'number_of_annual_intake' => $this->number_of_annual_intake
        ];
    }
}
