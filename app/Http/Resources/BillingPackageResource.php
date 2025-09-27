<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BillingPackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "title" => $this->title,
            "billing_category" => $this->billingSubCategory->billingCategory,
            "billing_sub_category" => $this->billingSubCategory,
            "price" => $this->price,
            "frequency" => $this->frequency,
            "description" => $this->description,
            "stakeholder" => $this->stakeholder
        ];
    }
}
