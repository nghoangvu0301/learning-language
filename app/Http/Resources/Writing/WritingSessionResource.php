<?php

namespace App\Http\Resources\Writing;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WritingSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'type_label' => $this->type === 'listening' ? '📚 Từ bài nghe' : '✏️ Tự do',
            'topic_name' => $this->whenLoaded('topic', fn() => $this->topic->name ?? 'Không chủ đề', 'Không chủ đề'),
            'original_content' => $this->when($this->relationLoaded('answers'), $this->original_content),
            'masked_content' => $this->when($this->relationLoaded('answers'), $this->masked_content),
            'score' => $this->score,
            'total_blank' => $this->total_blank,
            'correct_blank' => $this->correct_blank,
            'status' => $this->status,
            'status_label' => $this->status === 'completed' ? '✅ Hoàn thành' : '⏳ Đang làm',
            'created_at' => $this->created_at?->format('d/m/Y H:i'),
            'answers' => WritingAnswerResource::collection($this->whenLoaded('answers')),
        ];
    }
}