<?php

namespace App\Http\Requests\Chinese;

use Illuminate\Foundation\Http\FormRequest;

class SubmitExerciseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'token'    => 'required|string',
            'answers'  => 'required|array',
            'answers.*' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'token.required' => 'Token bài tập không được để trống.',
            'answers.required' => 'Danh sách đáp án không được để trống.',
            'answers.array' => 'Đáp án phải là một mảng.',
        ];
    }
}