<?php

namespace App\Http\Requests;

use App\Rules\Name;
use Illuminate\Foundation\Http\FormRequest;

class UniversityApplicationRequest extends FormRequest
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
        if ($this->method() == 'PATCH') {
            return $this->updateRules();
        }

        return $this->createRules();
    }

    public function generalRules(): array
    {
        return [
            'intake_period' => 'required|in:January,May,September',
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'university_id' => 'required|exists:universities,id'
        ];
    }

    public function createRules(): array
    {
        return array_merge(
            $this->generalRules(),
            [
                // 'documents' => 'required|array|min:1',
                // 'documents.*.type' => 'required|string|distinct',
                // 'documents.*.file' => 'required|file|mimes:pdf,doc,docx,jpeg,png|max:2048',
            ]
        );
    }

    public function updateRules(): array
    {
        return array_merge(
            $this->generalRules(),
            [
                // 'documents' => 'nullable|array|min:1',
                // 'documents.*.type' => 'required|string|distinct',
                // 'documents.*.file' => 'required|file|mimes:pdf,doc,docx,jpeg,png|max:2048',
            ]
        );
    }
}
