<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WritingSession extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'listening_lesson_id',
        'topic_id',
        'original_content',
        'masked_content',
        'user_answer',
        'result',
        'score',
        'total_blank',
        'correct_blank',
        'status',
    ];

    protected $casts = [
        'masked_content' => 'array',
        'user_answer' => 'array',
        'result' => 'array',
        'score' => 'float',
    ];

    // ─── Relations ────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function listeningLesson(): BelongsTo
    {
        return $this->belongsTo(ListeningLesson::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(ListeningTopic::class, 'topic_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(WritingAnswer::class, 'writing_session_id');
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByTopic($query, ?int $topicId)
    {
        if ($topicId) {
            return $query->where('topic_id', $topicId);
        }
        return $query;
    }
}