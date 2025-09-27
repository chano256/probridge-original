<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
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
        return $this->isMethod('post') ? $this->createRules() : $this->updateRules();
    }

    public function createRules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'department_id' => 'required|exists:faculty_departments,id',
            'level' => 'required|in:Diploma,Certificate,Degree,Post graduate,Under graduate,PhD,Masters',
            'mode_of_study' => 'required|in:On Campus,Online,Research',
            'Tuition' => 'required|numeric',
            'offers_bursaries' => 'required|boolean',
            'offers_scholarships' => 'required|boolean',
            'scholarship_details' => 'nullable|string',
            'bursary_details' => 'nullable|string|max:191',
            'shortname' => 'required|string|max:10|unique:courses,shortname',
            'tuition_per_sem' => 'required|numeric',
            'relevant_subjects' => 'required|array|min:1',
            'desired_subjects' => 'required|array|min:1',
            'essential_subjects' => 'required|array|min:1',
            'application_fee' => 'required|numeric'
        ];
    }

    public function updateRules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'department_id' => 'required|exists:faculty_departments,id',
            'level' => 'required|in:Diploma,Certificate,Degree,Post graduate,Under graduate,PhD,Masters',
            'mode_of_study' => 'required|in:On Campus,Online,Research',
            'Tuition' => 'required|numeric',
            'offers_bursaries' => 'required|boolean',
            'offers_scholarships' => 'required|boolean',
            'scholarship_details' => 'nullable|string',
            'bursary_details' => 'nullable|string|max:191',
            'shortname' => 'required|string|max:10|unique:courses,shortname,' . $this->route('course')->id,
            'application_fee' => 'required|numeric',
            'tuition_per_sem' => 'required|numeric',
            'relevant_subjects' => 'required|array|min:1',
            'desired_subjects' => 'required|array|min:1',
            'essential_subjects' => 'required|array|min:1',
        ];
    }
}
