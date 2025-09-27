<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LowerEducationResultsResource extends JsonResource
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
            'student' => $this->student,
            'subjects' => $this->subjects,
            'aggregates' => $this->aggregates,
            'certificate' => $this->certificate,
            'transcript' => $this->transcript,
            'school_name' => $this->school_name,
            'district' => $this->district,
            'year' => $this->year,
            'division' => $this->division,
            'index_number' => $this->index_number
        ];
    }
}
