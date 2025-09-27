<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UniversityBioRequest extends FormRequest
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
            "university_id" => "required|exists:universities,id",
            "religious_affiliation" => "required|exists:religious_affiliations,name",
            "accreditation_status" => "required|exists:accreditation_statuses,name",
            "affiliated_body" => "required|exists:affiliated_bodies,name",
            "classification" => "required|in:Public,Private",
            "speciality" => "required|exists:school_specialities,name",
            "rank" =>  "nullable|exists:university_ranks,rank",
            "number_of_faculties" => "required|numeric",
            "website" => "nullable|string"
        ];
    }
}
