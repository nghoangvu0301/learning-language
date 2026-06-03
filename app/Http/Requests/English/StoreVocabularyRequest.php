<?php

namespace App\Http\Requests\English;

use Illuminate\Foundation\Http\FormRequest;

class StoreVocabularyRequest extends FormRequest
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
            'word'      => 'required|string|max:255',
            'type'      => 'required|string|max:50',
            'meaning'   => 'required|string',
            'pronunciation' => 'nullable|string|max:255',
            'is_public' => 'boolean',
        ];
    }
}
