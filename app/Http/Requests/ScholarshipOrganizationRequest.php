<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\Name;
use App\Rules\Phone;
use Illuminate\Foundation\Http\FormRequest;

class ScholarshipOrganizationRequest extends FormRequest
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
            'name' => ['required', new Name()],
            'primary_contact' =>  ['required', new Phone()], //as primary contact
            'email' => 'required|string|email|max:191',
            'website' => 'nullable|string|max:191',
            'category' => 'required|in:Scholarship,Bursary',
            'mission' => "required|string",
            'vision' => "required|string",
            'about' => "required|string",
            'secondary_contact' =>  ['nullable', new Phone()],
            'map_link' =>  "nullable|string",
            "address" => "nullable|array",
            "address.district" => "required_with:address|exists:districts,name",
            "address.county" => "required_with:address.district|exists:counties,name",
            "address.sub_county" => "required_with:address.county|exists:sub_counties,name",
            "address.parish" => "required_with:address.sub_county|exists:parishes,name",
            "address.village" => "required_with:address.parish|exists:villages,name",
            "postal_address" => "nullable|string"
        ];
    }
}
