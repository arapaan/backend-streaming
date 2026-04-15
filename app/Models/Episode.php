<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $fillable = [
        'anime_id',
        'episode_number',
        'title',
        'video_url',
        'duration_seconds',
        'aired_at',
    ];

    protected $casts = [
        'aired_at' => 'date',
    ];

    public function anime()
    {
        return $this->belongsTo(Anime::class);
    }
    
    public function watchHistories()
    {
        return $this->hasMany(WatchHistory::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    
    public function getIsNewAttribute(): bool
    {
        return $this->aired_at && $this->aired_at->greaterThanOrEqualTo(now()->subDays(7));
    }
}
