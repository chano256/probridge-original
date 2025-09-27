<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AgentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $arr =  [
            "id" => $this->id,
            "status" => $this->status,
            "user" => $this->user->only("id", "email", "name", "gender", "date_of_birth", "current_address", "home_address","primary_contact", "secondary_contact"),
            'wallpaper' => $this->user->wallpaper ? Storage::url($this->user->wallpaper) : null,
            'no_of_schools' =>$this->schools->count(),
            "national_id" => $this->national_id,
            "company_name" => $this->company_name,
            "registration_number" => $this->registration_number,
            "type" => $this->type,
            "religious_affiliation" =>  $this->religious_affiliation,
            "speciality" => $this->speciality,
            'year_of_establishment' => $this->year_of_establishment,
            "about" => $this->about,
            "region" => $this->region,
            "country" => $this->user->country ? $this->user->country->name : null,
            "no_of_students" => $this->noOfStudents(),
            'application_count' => [
                'pending' => $this->application()->whereStatus('pending')->count(),
                'successful' => $this->application()->whereStatus('approved')->count(),
                'rejected' => $this->application()->whereStatus('rejected')->count(),
            ],
        ];

        if ($request->route('agent')) {
            $arr['schools'] = $this->schools ? $this->schools->map(function ($school) {
                $user = $school->user;
                return [
                    'id' => $school->id,
                    'name' => $user->name,
                    'photo' => $user->photo ? Storage::url($user->photo) : null,
                    'bio' => $school->bio,
                    'primary_contact' => $user->primary_contact,
                    'current_address' => $user->current_address,
                ];
            }) : [];
            $arr['students'] = $this->students ? $this->students->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->user->name,
                    'bio' => $student->bio,
                    "p7_results" => $student->primarySevenResult,
                    "s4_results" => $student->seniorFourResult,
                    "s6_results" => $student->seniorSixResult,
                    "attachents" => $student->attachment,
                    "career_choices" => $student->careerChoice,
                    "national_id" => $student->national_id,
                    "occupation" => $student->occupation,
                    'wallpaper' => $student->user->wallpaper ? Storage::url($student->user->wallpaper) : null,
                ];
            }) : [];
        }

        return $arr;
    }
}
