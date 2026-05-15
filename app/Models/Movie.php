<?php

namespace App\Models;

use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use App\Models\Actor;

class Movie extends Model
{
    protected $fillable = [
        'tmdb_id',
        'title',
        'overview',
        'poster_path',
        'release_date',
        'vote_average',
        'trailer_key',
        'video_url',
        'last_synced_at'
    ];

    public function actors()
    {
        // Change 'actor_movie' back to 'movie_actor'
        return $this->belongsToMany(Actor::class, 'movie_actor') 
                    ->withPivot('character_name', 'order')
                    ->withTimestamps();
    }

    public function blogs() {
        return $this->hasMany(Movieblog::class);
    }

    public function syncWithTmdb($tmdbId) {
        $response = Http::get("https://api.themoviedb.org/3/movie/{$tmdbId}", [
            'api_key' => config('services.tmdb.key'),
            'append_to_response' => 'videos,credits'
        ]);
    }
}
