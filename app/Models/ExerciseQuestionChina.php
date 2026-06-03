<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExerciseQuestionChina extends Model
{
    use HasFactory;

    protected $table = 'exercise_questions_china';

    protected $fillable = [
        'exercise_session_id',
        'vocabulary_id',
        'question_type',
        'question_index',
        'prompt',
        'expected',
        'pinyin_hint',
        'type',
        'pronunciation',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(ExerciseSessionChina::class, 'exercise_session_id');
    }

    public function vocabulary(): BelongsTo
    {
        return $this->belongsTo(VocabularyChina::class, 'vocabulary_id');
    }

    public function answer(): HasOne
    {
        return $this->hasOne(ExerciseAnswerChina::class, 'exercise_question_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(ExerciseMcqOptionChina::class, 'question_id');
    }
}