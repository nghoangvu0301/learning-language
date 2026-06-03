<?php

namespace App\Http\Requests\English;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVocabularyRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'word'      => 'sometimes|string|max:255',
            'type'      => 'sometimes|string|max:50',
            'meaning'   => 'sometimes|string',
            'pronunciation' => 'nullable|string|max:255',
            'is_public' => 'boolean',
        ];
    }
}
