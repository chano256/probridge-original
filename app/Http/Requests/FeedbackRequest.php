<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeedbackRequest extends FormRequest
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
            'category' => 'required|string|max:50',
            'message' => 'required|string|max:255',
            'email' => 'required|email',
            'rating' => 'nullable|numeric|max:100'
        ];
    }

    public function getValidatorInstance()
    {
        $data = $this->all();
        $data['rating'] = $data['rating'] ?? 0;

        return parent::getValidatorInstance();
    }
}
