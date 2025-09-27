<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SystemMetricResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "user" => $this->user,
            "metric_owner" => $this->metric_owner, 
            "metric_type" => $this->metric_type,
            "session_id" => $this->session_id
        ];
    }
}
