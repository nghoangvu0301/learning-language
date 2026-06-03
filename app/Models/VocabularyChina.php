<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VocabularyChina extends Model
{
    use HasFactory;

    protected $table = 'vocabulary_china';

    protected $fillable = [
        'user_id',
        'is_public',
        'word',
        'meaning',
        'type',
        'pinyin',
        'tone',
        'radical_id',
        'stroke_count',
        'examples',
        'audio_url',
        'pronunciation',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'tone' => 'integer',
        'stroke_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function radical(): BelongsTo
    {
        return $this->belongsTo(Radical::class);
    }

    public function strokes(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Stroke::class, 'character_strokes', 'vocabulary_id', 'stroke_id')
                    ->withPivot('order_number')
                    ->withTimestamps();
    }

    /**
     * Scope: public vocabularies only.
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope: private vocabularies belonging to a specific user.
     */
    public function scopePrivate($query, ?int $userId = null)
    {
        $userId = $userId ?? auth()->id();
        return $query->where('user_id', $userId)->where('is_public', false);
    }

    /**
     * Scope: all vocabularies accessible to a user (public + owned).
     */
    public function scopeAccessible($query, ?int $userId = null)
    {
        $userId = $userId ?? auth()->id();
        return $query->where(function ($q) use ($userId) {
            $q->where('is_public', true)
              ->orWhere('user_id', $userId);
        });
    }

    /**
     * Scope: filter by tone.
     */
    public function scopeOfTone($query, int $tone)
    {
        return $query->where('tone', $tone);
    }

    /**
     * Scope: filter by radical.
     */
    public function scopeOfRadical($query, int $radicalId)
    {
        return $query->where('radical_id', $radicalId);
    }

    /**
     * Get tone display symbol.
     */
    public function getToneSymbolAttribute(): string
    {
        $symbols = [
            1 => 'ā', 2 => 'á', 3 => 'ǎ', 4 => 'à', 0 => 'a'
        ];
        return $symbols[$this->tone] ?? '';
    }

    /**
     * Get pinyin with tone mark (e.g. ni3 → nǐ).
     */
    public function getPinyinWithToneAttribute(): string
    {
        return $this->pinyin . $this->tone;
    }
}