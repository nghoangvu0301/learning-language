<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharacterStroke extends Model
{
    use HasFactory;

    protected $table = 'character_strokes';

    protected $fillable = [
        'vocabulary_id', 'stroke_id', 'order_number'
    ];

    public function vocabulary(): BelongsTo
    {
        return $this->belongsTo(Vocabulary::class);
    }

    public function stroke(): BelongsTo
    {
        return $this->belongsTo(Stroke::class);
    }
}