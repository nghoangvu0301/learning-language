<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Chinese tones model (1, 2, 3, 4, neutral).
 */
class Tone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'symbol', 'mark', 'description', 'example_char', 'example_word'
    ];

    public function vocabularies(): HasMany
    {
        return $this->hasMany(Vocabulary::class);
    }
}