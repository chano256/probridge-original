<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArenaRequest extends FormRequest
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
        $arr =  [
            'universities' => 'nullable|required_without_all:high_schools,agents,students,scholarships|array|min:1',
            'universities.*' => 'exists:universities,id',

            'high_schools' => 'nullable|required_without_all:universities,agents,students,scholarships|array|min:1',
            'high_schools.*' => 'exists:high_schools,id',

            'agents' => 'nullable|required_without_all:universities,high_schools,students,scholarships|array|min:1',
            'agents.*' => 'exists:agents,id',

            'students' => 'nullable|required_without_all:universities,high_schools,agents,scholarships|array|min:1',
            'students.*' => 'exists:students,id',

            'scholarships' => 'nullable|required_without_all:universities,high_schools,agents,students|array|min:1',
            'scholarships.*' => 'exists:scholarships,id',
        ];

        //request()->route()->getName();

        if (!request()->routeIs('arena.item.add')) {
            $arr['user_id'] = 'required|exists:users,id';

        }
        return $arr;
    }
}
