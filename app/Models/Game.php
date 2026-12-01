<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'game_type',
        'difficulty',
        'duration',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(GameCategory::class, 'category_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order_number');
    }

    public function activeQuestions(): HasMany
    {
        return $this->hasMany(Question::class)->where('status', 'active')->orderBy('order_number');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(GameSession::class);
    }

    public function getGameTypeLabelAttribute(): string
    {
        return match ($this->game_type) {
            'tebak_gambar' => 'Tebak Gambar Alkitab',
            'tebak_tokoh' => 'Tebak Tokoh Alkitab',
            'kuis' => 'Kuis Alkitab',
            'susun_ayat' => 'Susun Ayat Alkitab',
            'tebak_cerita' => 'Tebak Cerita Alkitab',
            'mewarnai' => 'Mewarnai Gambar',
            default => ucfirst(str_replace('_', ' ', $this->game_type)),
        };
    }
}
