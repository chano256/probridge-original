<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScholarshipEligibilityCreteriaRequest extends FormRequest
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
            'scholarship_id' => 'required|exists:scholarships,id',
            'nationality' => 'required|string',
            'min_age' => 'required|integer',
            'max_age' => 'required|integer|gt:min_age',
            'academic_performance' => 'required|string|max:191',
            'financial_need' => 'required|string|max:191',
            'program_of_study' => 'required|string|max:191',
            'geographical_location' => 'required|string|max:191',
            'gender_focus' => 'required|string|max:191',
            'special_requirements' => 'required|string|max:191'
        ];
    }
}
