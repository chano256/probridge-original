<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HigherEducationResultsRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'student_id' => 'required|exists:students,id',
            'university_id' => 'required|exists:universities,id',
            'course_id' => 'required|exists:courses,id',
            'certificate' => 'nullable|mimetypes:application/pdf|file|max:2048',
            'transcript' => 'nullable|mimetypes:application/pdf|file|max:2048',
            "class" => "required|max:100|in:First,Second Upper,Second Lower,Third,Fourth,Fifth",
            "year" => "required|digits:4|before_or_equal:" . now()->year,
            "cgpa" => "required|numeric"
        ];
    }
}
