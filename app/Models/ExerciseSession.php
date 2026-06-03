<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExerciseSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'direction',
        'scoring_mode',
        'session_type',
        'parent_session_id',
        'version',
        'started_at',
        'finished_at',
        'total_questions',
        'correct_count',
        'score_points',
        'snapshot_questions',
    ];

    protected $casts = [
        'snapshot_questions' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(ExerciseQuestion::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function childVersions(): HasMany
    {
        return $this->hasMany(ExerciseSession::class, 'parent_session_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ExerciseSession::class, 'parent_session_id');
    }
}