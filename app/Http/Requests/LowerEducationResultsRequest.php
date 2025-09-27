<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LowerEducationResultsRequest extends FormRequest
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
            'subjects' => 'required|array|min:1',
            'subjects.*.name' => 'required|string|max:50',
            'subjects.*.grade' => 'required|string|max:10',
            'aggregates' => 'required|max:191',
            'certificate' => 'nullable|mimetypes:application/pdf|file|max:2048',
            'transcript' => 'nullable|mimetypes:application/pdf|file|max:2048',
            "school_name" => "required|max:100",
            "district_id" => "required|exists:districts,id",
            "year" => "required|digits:4|before_or_equal:" . now()->year,
            "division" => "required|integer",
            "index_number" => "required|string"
        ];
    }
}
