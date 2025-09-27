<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "txn_code" => $this->txn_code,
            //application_fee,subscription_fee,scholarship_fee,bank_charge,advert
            "transaction_type" => $this->transaction_type,
            "received_by" => $this->receiver,
            "amount" => $this->amount,
            "reason" => $this->reason,
            "channel" => $this->channel,
            "deleted" => $this->deleted,
            "processed"  => $this->processed 
        ];
    }
}
