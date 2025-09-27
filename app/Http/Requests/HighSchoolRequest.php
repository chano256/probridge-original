<?php

namespace App\Http\Requests;

use App\Rules\Name;
use Illuminate\Foundation\Http\FormRequest;

class HighSchoolRequest extends FormRequest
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
            'user_id' => "required|integer|exists:users,id",
            'motto' =>  "nullable|string",
            'year_of_registration' => "nullable|digits:4",
            'mission' => "nullable|string",
            "vision" => "nullable|string",
            "about_us" => "nullable|string",
        ];
    }

    public function updateRules(): array
    {
        return [
            'name' => ['required', new Name()],
            'motto' =>  "required|string",
            'year_of_registration' => "required|digits:4",
            'mission' => "required|string",
            "vision" => "required|string",
            "about_us" => "required|string",
            //bio details
            "school_type" => "required|exists:school_types,name",
            "School_gender" =>  "required|exists:school_genders,name",
            "religious_affiliation" => "required|exists:religious_affiliations,name",
            "level" => "required|exists:school_levels,name",
            "population" => "nullable|string",
            "description" => "nullable|string|min:2",
            "no_of_s4_candidates" => "required|string",
            "no_of_s6_candidates" => "required|string",
            "intake_number" => "required|string",
            "lot_number" => "nullable|string",
            "website" => "nullable|string",
            "affiliated_body" => "nullable|string"
        ];
    }
}
