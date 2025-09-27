<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           "receiver_id" => "required|exists:users,id",
            "txn_code" => "required|string",
            //application_fee,subscription_fee,scholarship_fee,bank_charge,advert
            "transaction_type" => "required|string",
            "processed_by" => "required|exists:users,id",
            "amount" => "required|decimal:0,2",
            "reason" => "required|string",
            "channel" => "nullable|string",
        ];
    }
}
