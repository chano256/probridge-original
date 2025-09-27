<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends UserRequest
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
        if ($this->isMethod('POST')) {
            return $this->createRules();
        }

        if ($this->isMethod('PATCH')) {
            return $this->updateRules();
        }

        return [];
    }

    public function createRules(): array
    {
        return [
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:Male,Female',
            'user_id' => 'required|exists:users,id',
        ];
    }

    public function updateRules(): array
    {
        $user_id = $this->route('student')->user_id;
        return array_merge($this->generalRules($user_id), $this->studentRules());
    }

    protected function studentRules(): array
    {
        $id = $this->route('student')->id;
        return [
            "national_id" => "nullable|string|max:50|unique:students,national_id," . $id,
            "occupation" => "nullable|string|max:50"
        ];
    }
}
