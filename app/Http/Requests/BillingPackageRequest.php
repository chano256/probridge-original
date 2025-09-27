<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BillingPackageRequest extends FormRequest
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
            'title' =>"nullable|string",
            'price' => "required|decimal:0,2",
            'billing_sub_category_id' => "required|exists:billing_sub_categories,id",
            'frequency' => "required|string|in:Quarterly,Annually,Monthly",
            "description" => "nullable|string",
            "stakeholder" => "required|in:School,University,Agent,Student"
        ];
    }
}
