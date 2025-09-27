<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScholarshipResource extends JsonResource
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
            'scholarship_type' => $this->scholarship_type,
            'sponsoring_organization' => $this->sponsoring_organization,
            'available_slots' => $this->available_slots,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'application_deadline' => $this->application_deadline,
            'total_scholarship_value' => $this->total_scholarship_value,
            'course' => $this->course
        ];
    }
}
