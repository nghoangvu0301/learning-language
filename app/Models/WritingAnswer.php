<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WritingAnswer extends Model
{
    protected $fillable = [
        'writing_session_id',
        'segment_index',
        'blank_index',
        'correct_word',
        'user_word',
        'is_correct',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    // ─── Relations ────────────────────────────────────────────────

    public function session(): BelongsTo
    {
        return $this->belongsTo(WritingSession::class, 'writing_session_id');
    }
}