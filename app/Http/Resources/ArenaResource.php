<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArenaResource extends JsonResource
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
            'user' => $this->user->only('id', 'name'),
            'universities' => $this->universities()->map(function ($uni) {
                return [
                    'id' => $uni->id,
                    'name' => $uni->user->name,
                    'code' => $uni->code,
                    'registration_number' => $uni->registration_number,
                    'year_of_establishment' => $uni->year_of_establishment
                ];
            }),
            'high_schools' => $this->highSchools()->map(function ($sch) {
                return [
                    'id' => $sch->id,
                    'name' => $sch->user->name,
                    'motto' => $sch->motto,
                    'year_of_registration' => $sch->year_of_registration
                ];
            }),
            'agents' => $this->agents()->map(function ($ag) {
                return [
                    'id' => $ag->id,
                    'name' => $ag->user->name,
                    'contact' => $ag->user->primary_contact,
                ];
            }),
            'students' => $this->students()->map(function ($stud) {
                return [
                    'id' => $stud->id,
                    'name' => $stud->user->name,
                ];
            }),
            'scholarships' => $this->scholarships()->map(function ($scholar) {
                return [
                    'id' => $scholar->id,
                    'scholarship_type_id' => $scholar->scholarship_type->name,
                    'sponsoring_organization_id' => $scholar->sponsoring_organization->name,
                    'available_slots' => $scholar->available_slots,
                    'start_date' => $scholar->start_date,
                    'end_date' => $scholar->end_date,
                    'application_deadline' => $scholar->application_deadline,
                ];
            }),
        ];
    }
}
