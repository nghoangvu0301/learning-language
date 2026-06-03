<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExerciseAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'exercise_question_id',
        'answered_at',
        'user_answer',
        'is_correct',
        'points',
        'scoring_detail',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'is_correct' => 'boolean',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(ExerciseQuestion::class, 'exercise_question_id');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(ExerciseSession::class, 'session_id');
    }
}