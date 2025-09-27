<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FinanceSettingRequest extends FormRequest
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
            "user_id" => "nullable|exists:users,id",
            "end_of_fiscal_year_month" => "required|date_format:m",
            "end_of_fiscal_year_day" => "required|integer|date_format:d|digits_between:1,2",
            "start_of_fiscal_year_month" => "required|string|date_format:m",
            "start_of_fiscal_year_day" => "required|integer|digits_between:1,2|date_format:d",
            "currency" => "required|in:UGX,USD,KSH,TSH",
        ];
    }
}
