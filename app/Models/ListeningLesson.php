<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ListeningLesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',      
        'topic_id',
        'language',
        'title',
        'content',
        'content_html',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function wordMeanings(): HasMany
    {
        return $this->hasMany(ListeningWordMeaning::class, 'lesson_id');
    }
    
    // 👈 THÊM QUAN HỆ VỚI USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function topic()
    {
        return $this->belongsTo(ListeningTopic::class, 'topic_id');
    }
}