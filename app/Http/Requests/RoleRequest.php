<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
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
            'name' => ['required', 'regex:/^[a-zA-Z\s]+$/','unique:roles'],
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i',
            'permissions' => 'nullable|min:1',
            'permissions.*' => 'exists:permissions,name',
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
            'name' => ['required', 'regex:/^[a-zA-Z\s]+$/', Rule::unique('roles', 'name')->ignore($this->role)],
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i',
            'permissions' => 'nullable|min:1',
            'permissions.*' => 'exists:permissions,name',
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
