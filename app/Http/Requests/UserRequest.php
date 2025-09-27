<?php

namespace App\Http\Requests;

use App\Rules\Name;
use App\Rules\Phone;
use App\Rules\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
        if ($this->isMethod('post')) {
            return $this->createRules();
        }

        if ($this->isMethod('patch')) {
            return $this->updateRules();
        }

        return [];
    }

    public function createRules(): array
    {
        return [
            'name' => ['required', new Name()],
            'email' => 'required|email|max:255|unique:users',
            'primary_contact' => ['required', new Phone(), 'unique:users'],
            'secondary_contact' => ['nullable', new Phone()],
            'password' => ['required', 'string', 'confirmed',new StrongPassword()],
            'address' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'user_types' => 'required|exists:user_types,name'
        ];
    }

    public function updateRules(): array
    {
        return $this->generalRules();
    }

    public function generalRules($id = null): array
    {
        $id = $id ?? $this->route('id');
    
        return [
            'name' => ['required', new Name()],
            'email' => 'required|email|max:255|unique:users,email,'.$id,
            'primary_contact' => ['required', new Phone(), 'unique:users,primary_contact,'.$id],
            'secondary_contact' => ['nullable', new Phone()],
            "gender" => "required_unless:user_types,University,School|in:Male,Female",
            "date_of_birth" => "nullable|date|date_format:Y-m-d|before_or_equal:today",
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
            "code" => "nullable|string|exists:university_codes,short_code"
        ];
    }
}
