<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FinanceSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "end_of_fiscal_year" => $this->end_of_fiscal_year,
            "start_of_fiscal_year" => $this->start_of_fiscal_year,
            "currency" => $this->currency,
        ];
    }
}
