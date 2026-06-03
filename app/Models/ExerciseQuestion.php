<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExerciseQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'exercise_session_id',
        'vocabulary_id',
        'question_type',
        'question_index',
        'prompt_en',
        'prompt_vi',
        'answer_en',
        'answer_vi',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(ExerciseSession::class);
    }

    public function vocabulary(): BelongsTo
    {
        return $this->belongsTo(Vocabulary::class);
    }

    public function answer(): HasOne
    {
        return $this->hasOne(ExerciseAnswer::class, 'exercise_question_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(ExerciseMcqOption::class, 'question_id');
    }
}