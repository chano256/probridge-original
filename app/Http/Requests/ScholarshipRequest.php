<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScholarshipRequest extends FormRequest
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
            'name' => 'required|string|max:191',
            'course_id' => 'required|exists:courses,id',
            'scholarship_type_id' => 'required|exists:scholarship_types,id',
            'sponsoring_organization_id' => 'required|exists:scholarship_organizations,id',
            'available_slots' => 'required|integer',
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
            'application_deadline' => 'required|date',
            'total_scholarship_value' => 'required|numeric',
        ];
    }
}
