<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PermissionRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {

        // check validation for either creating or updating user
        if ($this->isMethod('post')) {
            return $this->createRules();
        } elseif ($this->isMethod('patch')) {
            return $this->updateRules();
        }
        return [];
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function createRules()
    {
        return [
            'name' => ['required', 'regex:/^[a-zA-Z\s]+$/','unique:permissions'],
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function updateRules()
    {
        return [
            'name' => ['required', 'regex:/^[a-zA-Z\s]+$/', Rule::unique('permissions', 'name')->ignore($this->permission)],
        ];
    }


    /**
     *  Filters to be applied to the input.
     *
     * @return array
     */
    public function filters()
    {
        return [
            'name' => 'lowercase'
        ];
    }

}
