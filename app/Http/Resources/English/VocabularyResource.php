<?php

namespace App\Http\Resources\English;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VocabularyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'word'          => $this->word,
            'pronunciation' => $this->pronunciation,
            'type'          => $this->type,
            'meaning'       => $this->meaning,
            'is_public'     => (bool) $this->is_public,
            'user_id'       => $this->user_id,
            'created_at'    => $this->created_at?->toIso8601String(),
            'updated_at'    => $this->updated_at?->toIso8601String(),
        ];
    }
}
