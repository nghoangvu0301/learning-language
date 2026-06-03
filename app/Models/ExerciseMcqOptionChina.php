<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExerciseMcqOptionChina extends Model
{
    use HasFactory;

    protected $table = 'exercise_mcq_options_china';

    protected $fillable = [
        'question_id',
        'option_text',
        'is_correct',
        'temp_index',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(ExerciseQuestionChina::class, 'question_id');
    }
}