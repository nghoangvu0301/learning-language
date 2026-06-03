<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Stroke extends Model
{
    use HasFactory;

    protected $fillable = [
        'character', 'name', 'stroke_order', 'image_url'
    ];

    public function vocabularies(): BelongsToMany
    {
        return $this->belongsToMany(Vocabulary::class, 'character_strokes')
                    ->withPivot('order_number')
                    ->withTimestamps();
    }
}