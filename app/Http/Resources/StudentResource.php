<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            //"former_p7_school" => $this->former_p7_school,
           // "former_P7_school_address" => $this->former_P7_school_address,
            "status" => $this->status,
            "user" => $this->user->only("id", "email", "name", "gender", "date_of_birth", "current_address", "home_address","primary_contact", "secondary_contact"),
            "p7_results" => $this->primarySevenResult,
            "s4_results" => $this->seniorFourResult,
            "s6_results" => $this->seniorSixResult,
            "attachents" => $this->attachment,
            "bio" => $this->bio,
            "career_choices" => $this->careerChoice ? $this->careerChoice->map(function($ch) { return ['university' => $ch->university, 'courses' => $ch->courses()];})->toArray() : null,
            "national_id" => $this->national_id,
            "occupation" => $this->occupation,
            'wallpaper' => $this->user->wallpaper ? Storage::url($this->user->wallpaper) : null,
            'application_count' => [
                'pending' => $this->application()->whereStatus('pending')->count(),
                'successful' => $this->application()->whereStatus('approved')->count(),
                'rejected' => $this->application()->whereStatus('rejected')->count(),
            ],
        ];
    }
}
