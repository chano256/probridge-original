<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CampusRequest extends FormRequest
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

    protected function createRules()
    {
        return $this->generalRules();
    }

    protected function updateRules()
    {
        $campus = $this->route('campus')->id;
        return array_merge(
            $this->generalRules(),
            [
                'name' => [
                    'required',
                    Rule::unique('campuses')->ignore($campus),
                ],
                'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]
        );
    }

    protected function generalRules()
    {
        return [
            'name' => 'required|unique:campuses,name',
            'university_id' => 'required|exists:universities,id',
            'motto' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'year_of_establishment' => 'required|integer|min:4',
            'population' => 'required|integer',
            'intake_number' => 'required|integer',
            'lot_number' => 'required|integer',
            'address' => 'required|string|max:100',
            'religious_affiliation' => 'required|in:Christian,Islamic,Secular',
            'accreditation_status' => 'required|in:Chattered,Licensed',
            'affiliated_body' => 'required|in:National,International',
            'classification' => 'required|in:Public,Private',
            'speciality' => 'required|in:General,Technical,Specialized',
            'rank' => 'required|in:National,International',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
