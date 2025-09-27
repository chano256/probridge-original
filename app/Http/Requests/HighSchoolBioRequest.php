<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HighSchoolBioRequest extends FormRequest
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
            "school_id" => "required|exists:high_schools,id",
            "school_type" => "required|exists:school_types,name",
            "School_gender" =>  "required|exists:school_genders,name",
            "religious_affiliation" => "required|exists:religious_affiliations,name",
            "level" => "required|exists:school_levels,name",
            "population" => "required|string",
            "description" => "required|string|min:2",
            "no_of_s4_candidates" => "required|string",
            "no_of_s6_candidates" => "required|string",
            "intake_number" => "required|string",
            "lot_number" => "required|string",
            "website" => "nullable|string"
        ];
    }
}
