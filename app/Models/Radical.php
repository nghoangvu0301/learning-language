<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Radical extends Model
{
    use HasFactory;

    protected $fillable = [
        'character', 'meaning', 'stroke_count', 'pinyin', 'position', 'examples'
    ];

    public function vocabularies(): HasMany
    {
        return $this->hasMany(Vocabulary::class);
    }

    public function vocabulariesChina(): HasMany
    {
        return $this->hasMany(VocabularyChina::class);
    }
}