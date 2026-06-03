<?php

namespace App\Http\Requests\Chinese;

use Illuminate\Foundation\Http\FormRequest;

class GenerateExerciseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'session_type' => 'required|in:hanzi_meaning,meaning_hanzi,pinyin_hanzi,hanzi_pinyin,tone,radical',
            'count'        => 'nullable|integer|min:1|max:100',
            'redo_session_id' => 'nullable|integer|exists:exercise_sessions_china,id',
            'scoring_mode' => 'nullable|in:mcq,fill',
        ];
    }

    public function messages(): array
    {
        return [
            'session_type.required' => 'Loại bài tập không được để trống.',
            'session_type.in' => 'Loại bài tập không hợp lệ.',
            'redo_session_id.exists' => 'Bài tập cũ không tồn tại.',
        ];
    }
}