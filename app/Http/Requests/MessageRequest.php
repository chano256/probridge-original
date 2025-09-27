<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MessageRequest extends FormRequest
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
        if ($this->method() == "POST") {
            return $this->createRules();
        }

        if ($this->method() == "PATCH") {
            return $this->updateRules();
        }

        return [];
    }

    public function generalRules(): array
    {
        return [
            "receiver_id" => "required|exists:users,id",
            "chat_id" => "nullable|exists:chats,id",
            "message_text" => "required|string|min:2",
        ];
    }

    public function createRules(): array
    {
        return $this->generalRules();
    }

    public function updateRules(): array
    {
        return [
            "message_text" => "required|string|min:2",
        ];
    }
}
