<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExerciseSessionChina extends Model
{
    use HasFactory;

    protected $table = 'exercise_sessions_china';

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ExerciseQuestionChina::class, 'exercise_session_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ExerciseSessionChina::class, 'parent_session_id');
    }

    public function childVersions(): HasMany
    {
        return $this->hasMany(ExerciseSessionChina::class, 'parent_session_id');
    }

    public function hasVersions(): bool
    {
        return $this->childVersions()->exists();
    }

    public function getAllVersions(): \Illuminate\Database\Eloquent\Collection
    {
        return ExerciseSessionChina::where(function($q) {
            $q->where('id', $this->id)
              ->orWhere('parent_session_id', $this->id);
        })->orderBy('version', 'asc')->get();
    }
}