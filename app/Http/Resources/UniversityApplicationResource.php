<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UniversityApplicationResource extends JsonResource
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
            'student_id' => $this->student_id,
            'course' => $this->course,
            'intake_period' => $this->intake_period,
            'status' => $this->status,
            'approve_reject_user' => $this->approve_reject_by ? $this->approveRejectUser->name : null,
            'admitted_by_user' => $this->admitted_by ? $this->admittedBy->name : null,
            'admitted_at' => $this->admitted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            "amount_to_pay" => $this->amount_to_pay,
            "balance" => $this->balance,
            "payment_ref_number" => $this->payment_ref_number,
            "draft" => $this->draft
        ];
    }
}
