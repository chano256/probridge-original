<?php

namespace App\Http\Requests;

use App\Rules\Name;
use Illuminate\Foundation\Http\FormRequest;

class UniversityRequest extends FormRequest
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
            //'website' => ['required','string','min:4', new UrlValidation()],
            'user_id' => "required|integer|exists:users,id",
            'code' =>  "nullable|string|exists:university_codes,short_code",
            'year_of_establishment' => "nullable|digits:4",
            'registration_number' => "nullable|numeric",
            'mission' => "nullable|string",
            "vision" => "nullable|string",
            "about_us" => "nullable|string",
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'latitude' =>  'nullable|decimal:0,2:',
            'longitude' => 'nullable|decimal:0,2:',
            'motto' => "nullable|string",
            'number_of_annual_intake' => 'nullable|integer'
        ];
    }

    public function updateRules(): array
    {
        return [
            'code' => "required|string" ,  //"required|string|exists:university_codes,short_code",
            'year_of_establishment' => "required|digits:4",
            'registration_number' => "required|numeric",
            'mission' => "required|string",
            "vision" => "required|string",
            "about_us" => "required|string",
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'name' => ['nullable', new Name()],
            "current_address" => "nullable|array",
            "home_address" => "nullable|array",
            "current_address.district" => "required_with:current_address|exists:districts,name",
            "current_address.county" => "required_with:current_address.district|exists:counties,name",
            "current_address.sub_county" => "required_with:current_address.county|exists:sub_counties,name",
            "current_address.parish" => "required_with:current_address.sub_county|exists:parishes,name",
            "current_address.village" => "required_with:current_address.parish|exists:villages,name",
            "home_address.district" => "required_with:home_address|exists:districts,name",
            "home_address.county" => "required_with:home_address.district|exists:counties,name",
            "home_address.sub_county" => "required_with:home_address.county|exists:sub_counties,name",
            "home_address.parish" => "required_with:home_address.sub_county|exists:parishes,name",
            "home_address.village" => "required_with:home_address.parish|exists:villages,name",
            "religious_affiliation" => "required|exists:religious_affiliations,name",
            "accreditation_status" => "required|exists:accreditation_statuses,name",
            "affiliated_body" => "nullable|exists:affiliated_bodies,name",
            "classification" => "nullable|in:Public,Private",
            'number_of_annual_intake' => 'nullable|string',
            'motto' => "nullable|string",
            "speciality" => "required|exists:school_specialities,name",
            "rank" =>  "nullable|exists:university_ranks,rank",
            "number_of_faculties" => "nullable|numeric",
            "website" => "nullable|string"
        ];
    }
}
