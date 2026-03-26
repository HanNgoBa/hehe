<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserCreateRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:administrator,subscriber',
            'plan_id' => 'required|exists:plans,id',
            'is_active'     => 'sometimes|boolean',
        ];
    }

    /**
     * Customize error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Email này đã được sử dụng.',
            'plan_id.exists' => 'Gói dịch vụ không tồn tại.',
            'role.in' => 'Vui lòng chọn một vai trò hợp lệ.',
        ];
    }
}
