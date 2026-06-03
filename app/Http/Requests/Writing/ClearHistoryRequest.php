<?php

namespace App\Http\Requests\Writing;

use Illuminate\Foundation\Http\FormRequest;

class ClearHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'nullable|string|in:listening,free',
            'topic_id' => 'nullable|integer|exists:listening_topics,id',
        ];
    }

    public function messages(): array
    {
        return [
            'type.in' => 'Loại bài viết không hợp lệ.',
            'topic_id.exists' => 'Chủ đề không tồn tại.',
        ];
    }
}