<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgentRequest extends UserRequest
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
            'gender' => 'required|in:Male,Female'
        ];
    }

    public function updateRules(): array
    {
        $user_id = $this->route('agent')->user_id;
        return array_merge($this->generalRules($user_id), $this->agentRules());
    }

    public function agentRules(): array
    {
        $id = $this->route('agent')->id;
        return [
            "national_id" => "required|string|max:50|unique:agents,national_id," . $id,
            "type" => "required|in:Company,Private",
            "company_name" => "nullable|required_if:type,Company|string|max:50",
            "registration_number" => "nullable|required_if:type,Company|string|max:50",
            "religious_affiliation" => "nullable|exists:religious_affiliations,name",
            "speciality" => "nullable|string",
            'year_of_establishment' => 'nullable|integer|min:4',
            "about" => "nullable|string",
            "country_id" => "nullable|integer",
            "region" => "nullable|array",
        ];
    }
}
