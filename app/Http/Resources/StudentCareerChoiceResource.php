<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentCareerChoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "university" =>  [
                    'id' => $this->university->id,
                    'name' => $this->university->user->name,
                    'user_id' => $this->university->user_id,
                    'code' => $this->university->code
            ],
            "courses" => $this->courses()
        ];
    }
}
