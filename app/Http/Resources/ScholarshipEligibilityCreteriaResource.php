<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScholarshipEligibilityCreteriaResource extends JsonResource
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
            'scholarship_id' => $this->scholarship,
            'nationality' => $this->nationality,
            'min_age' => $this->min_age,
            'max_age' => $this->max_age,
            'academic_performance' => $this->academic_performance,
            'financial_need' => $this->financial_need,
            'program_of_study' => $this->program_of_study,
            'geographical_location' => $this->geographical_location,
            'gender_focus' => $this->gender_focus,
            'special_requirements' => $this->special_requirements
        ];
    }
}
