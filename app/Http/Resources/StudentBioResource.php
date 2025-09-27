<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentBioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "student_name" => $this->student->user->name,
            "former_p7_school" => $this->former_p7_school,
            "former_P7_school_address" => $this->former_P7_school_address,
        ];
    }
}
