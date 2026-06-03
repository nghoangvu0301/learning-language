<?php

namespace App\Http\Requests\Writing;

use Illuminate\Foundation\Http\FormRequest;

class StartWritingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lesson_id' => 'required|integer|exists:listening_lessons,id',
        ];
    }

    public function messages(): array
    {
        return [
            'lesson_id.required' => 'Vui lòng chọn bài học.',
            'lesson_id.exists' => 'Bài học không tồn tại.',
        ];
    }
}