<?php

namespace App\Http\Requests\Writing;

use Illuminate\Foundation\Http\FormRequest;

class StartFreeWritingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'text' => 'required|string|min:10',
            'topic_id' => 'nullable|integer|exists:listening_topics,id',
        ];
    }

    public function messages(): array
    {
        return [
            'text.required' => 'Vui lòng nhập đoạn văn.',
            'text.min' => 'Đoạn văn phải có ít nhất 10 ký tự.',
            'topic_id.exists' => 'Chủ đề không tồn tại.',
        ];
    }
}