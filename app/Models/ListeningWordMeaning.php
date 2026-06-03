<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ListeningWordMeaning extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'word',
        'start_pos',
        'end_pos',
        'user_meaning',
        'status',
    ];

    protected $casts = [
        'start_pos' => 'integer',
        'end_pos' => 'integer',
    ];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(ListeningLesson::class, 'lesson_id');
    }
}