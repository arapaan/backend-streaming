<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WatchHistory extends Model
{
    protected $fillable = [
        'user_id',
        'episode_id',
        'anime_id',
        'watched_seconds',
        'total_seconds',
        'last_watched_at',
    ];

    protected $casts = [
        'last_watched_at' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function episode()
    {
        return $this->belongsTo(Episode::class);
    }
    
    public function anime()
    {
        return $this->belongsTo(Anime::class);
    }

    public function getProgressPercentAttribute(): float
    {
        if ($this->total_seconds === 0) return 0;
        return round(($this->watched_seconds / $this->total_seconds) * 100, 1);
    }
}
