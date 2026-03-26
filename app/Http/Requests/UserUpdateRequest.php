<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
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
        $userId = $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'role' => 'required|in:administrator,subscriber',
            'plan_id' => 'required|exists:plans,id',
            'plan_expires_at' => 'required|date',
            'is_active'     => 'sometimes|boolean',
        ];
    }

    /**
     * Customize error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            //
        ];
    }
}
