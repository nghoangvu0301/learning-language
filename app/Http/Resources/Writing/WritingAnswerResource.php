<?php

namespace App\Http\Resources\Writing;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WritingAnswerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'segment_index' => $this->segment_index,
            'blank_index' => $this->blank_index,
            'correct_word' => $this->correct_word,
            'user_word' => $this->user_word,
            'is_correct' => (bool) $this->is_correct,
        ];
    }
}