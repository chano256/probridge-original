<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class HighSchoolResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $arr = [
            "id" => $this->id,
            "user" => $this->user->only('id', 'name', 'email'),
            "motto" => $this->motto,
            "year_of_registration" => $this->year_of_registration,
            "status" => $this->status,
            'mission' => $this->mission,
            "vision" => $this->vision,
            "about_us" => $this->about_us,
            "bio" => $this->bio ? $this->bio->only(
                //"school_name",
                "school_type",
                "School_gender",
                "religious_affiliation",
                "level",
                "population",
                "description",
                "no_of_s4_candidates",
                "no_of_s6_candidates",
                "intake_number",
                "lot_number",
                "website",
                'intake_number',
                'affiliated_body'
            ) : [],
            'wallpaper' => $this->user->wallpaper ? Storage::url($this->user->wallpaper) : null,
            'no_of_students' => $this->students->count(),
            'contact' => $this->user->primary_contact,
            'application_count' => [
                'pending' => $this->application()->whereStatus('pending')->count(),
                'successful' => $this->application()->whereStatus('approved')->count(),
                'rejected' => $this->application()->whereStatus('rejected')->count(),
            ],
        ];
        if ($request->route('highSchool')) {
            $arr['students'] = $this->students ? $this->students->map(function ($student) {
                $user = $student->user;
                return [
                    'id' => $student->id,
                    'name' => $user->name,
                    'photo' => $user->photo ? Storage::url($user->photo) : null,
                    'bio' => $student->bio,
                    "p7_results" => $student->primarySevenResult,
                    "s4_results" => $student->seniorFourResult,
                    "s6_results" => $student->seniorSixResult,
                    "attachents" => $student->attachment,
                    "career_choices" => $student->careerChoice ? $student->careerChoice->map(function($ch) { return ['university' => $ch->university, 'courses' => $ch->courses()];})->toArray() : null, 
                    "national_id" => $student->national_id,
                    "occupation" => $student->occupation,
                    'wallpaper' => $student->user->wallpaper ? Storage::url($student->user->wallpaper) : null,
                ];
            }) : [];
        }

        return $arr;
    }
}
