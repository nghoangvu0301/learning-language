<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->route('id');

        return [
            'name'     => 'sometimes|string|max:255',
            'email'    => [
                'sometimes',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => 'sometimes|string|min:8|confirmed|nullable',
            'role'     => 'sometimes|string|in:student,teacher,admin',
            'status'   => 'sometimes|string|in:active,inactive,banned',
        ];
    }

    public function messages(): array
    {
        return [
            'name.max'             => 'Tên không được vượt quá 255 ký tự.',
            'email.email'          => 'Email không hợp lệ.',
            'email.unique'         => 'Email này đã được sử dụng.',
            'password.min'         => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed'   => 'Xác nhận mật khẩu không khớp.',
            'role.in'              => 'Vai trò không hợp lệ.',
            'status.in'            => 'Trạng thái không hợp lệ.',
        ];
    }
}