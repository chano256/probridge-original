<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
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
            "name" => $this->name,
            "department" => $this->department->only(['id', 'name']),
            "level" => $this->level,
            "mode_of_study" => $this->mode_of_study,
            "Tuition" => $this->Tuition,
            "offers_bursaries" => $this->offers_bursaries,
            "offers_scholarships" => $this->offers_scholarships,
            "scholarship_details" => $this->scholarship_details,
            "bursary_details" => $this->bursary_details,
            "shortname" => $this->shortname,
            'tuition_per_sem' => $this->tuition_per_sem,
            'relevant_subjects' => $this->relevant_subjects,
            'desired_subjects' => $this->desired_subjects,
            'essential_subjects' => $this->essential_subjects,
            //"deleted")->default(false);
            "application_fee" => $this->application_fee,
        ];
    }
}
