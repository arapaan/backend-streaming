<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anime extends Model
{
    protected $fillable = [
        'title', 
        'title_alt',
        'description',
        'cover_url',
        'banner_url',
        'rating',
        'status', 
        'total_episodes', 
        'type', 
        'year', 
    ];

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
    
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'anime_genres');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function viewers()
    {
        return $this->belongsToMany(User::class, 'watch_histories')
                    ->withPivot('watched_seconds', 'total_seconds', 'last_watched_at')
                    ->withTimestamps();
    }
}
