<?php

namespace App\Http\Requests\Writing;

use Illuminate\Foundation\Http\FormRequest;

class SubmitWritingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'session_id' => 'required|integer|exists:writing_sessions,id',
            'answers' => 'nullable|array',
            'answers.*.segment_index' => 'required_with:answers.*.blank_index|integer|min:0',
            'answers.*.blank_index' => 'required_with:answers.*.segment_index|integer|min:0',
            'answers.*.user_word' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'session_id.required' => 'Thiếu session ID.',
            'session_id.exists' => 'Bài viết không tồn tại.',
            'answers.required' => 'Thiếu câu trả lời.',
            'answers.min' => 'Phải có ít nhất 1 câu trả lời.',
        ];
    }
}