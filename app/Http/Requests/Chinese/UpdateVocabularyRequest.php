<?php

namespace App\Http\Requests\Chinese;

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
            'pinyin'    => 'nullable|string|max:255',
            'tone'      => 'nullable|integer|min:0|max:4',
            'radical_id'=> 'nullable|integer|exists:radicals,id',
            'is_public' => 'boolean',
        ];
    }
}
