<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HigherEducationResultsResource extends JsonResource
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
            'university' => $this->university,
            'course' => $this->course,
            'aggregates' => $this->aggregates,
            'certificate' => $this->certificate,
            'transcript' => $this->transcript,
            'class' => $this->class,
            'year' => $this->year,
            'cgpa' => $this->cgpa
        ];
    }
}
