<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'genre_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'roblox_url',
        'difficulty',
        'play_style',
        'min_age',
        'is_featured',
        'views',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'min_age' => 'integer',
        'views' => 'integer',
    ];

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function moods(): BelongsToMany
    {
        return $this->belongsToMany(Mood::class, 'game_mood')->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function scopeWithIsFavoritedBy(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query;
        }

        return $query->withExists([
            'favorites as is_favorited' => fn ($favoriteQuery) => $favoriteQuery->where('user_id', $user->id),
        ]);
    }

    public function isFavoritedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if (array_key_exists('is_favorited', $this->attributes)) {
            return (bool) $this->attributes['is_favorited'];
        }

        return $this->favorites()->where('user_id', $user->id)->exists();
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (! $this->thumbnail) {
            return null;
        }

        if (Str::startsWith($this->thumbnail, ['http://', 'https://', '/'])) {
            return $this->thumbnail;
        }

        return Storage::disk('public')->url($this->thumbnail);
    }

    public function deleteThumbnailFile(): void
    {
        if (! $this->thumbnail || Str::startsWith($this->thumbnail, ['http://', 'https://', '/'])) {
            return;
        }

        Storage::disk('public')->delete($this->thumbnail);
    }
}
