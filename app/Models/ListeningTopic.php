<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ListeningTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'language',
    ];

    public function lessons(): HasMany
    {
        return $this->hasMany(ListeningLesson::class, 'topic_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
