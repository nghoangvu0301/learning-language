<?php

namespace App\Http\Resources\Chinese;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VocabularyChinaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'word'       => $this->word,
            'pinyin'     => $this->pinyin,
            'tone'       => $this->tone,
            'type'       => $this->type,
            'meaning'    => $this->meaning,
            'radical_id' => $this->radical_id,
            'is_public'  => (bool) $this->is_public,
            'user_id'    => $this->user_id,
            'radical'    => $this->whenLoaded('radical'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
