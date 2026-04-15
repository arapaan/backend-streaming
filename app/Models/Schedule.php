<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'anime_id',
        'episode_number',
        'day_of_week',
        'air_time',
        'status',
    ];

    public function anime()
    {
        return $this->belongsTo(Anime::class);
    }
    
    public function scopeOnDay($query, int $day)
    {
        return $query->where('day_of_week', $day);
    }
}
