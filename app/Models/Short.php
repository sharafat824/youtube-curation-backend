<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Short extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'title',
        'youtube_video_id',
        'youtube_channel_name',
        'thumbnail_url',
        'duration_seconds',
        'orientation',
        'status',
        'views',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'duration_seconds' => 'integer',
        'views' => 'integer',
    ];

    /**
     * Get the category that owns the short.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all users who favorited this short.
     */
    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }

    /**
     * Scope a query to only include active shorts.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include valid YouTube Shorts.
     * Valid shorts are: vertical orientation and duration <= 60 seconds.
     */
    public function scopeValidShorts(Builder $query): Builder
    {
        return $query->where('duration_seconds', '<=', 60)
            ->where('orientation', 'vertical');
    }

    /**
     * Get the YouTube embed URL.
     */
    protected function embedUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => "https://www.youtube.com/embed/{$this->youtube_video_id}",
        );
    }

    /**
     * Increment the view count.
     */
    public function incrementViews(): void
    {
        $this->increment('views');
    }
}
