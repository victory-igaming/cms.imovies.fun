<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Movie extends Model
{
    protected $fillable = [
        'tmdb_id',
        'title',
        'overview',
        'poster_path',
        'backdrop_path',
        'release_date',
        'runtime',
        'vote_average',
        'vote_count',
        'popularity',
        'trailer_key',
        'video_url',
        'last_synced_at',
        'status',
    ];

    public function actors()
    {
        return $this->belongsToMany(Actor::class, 'movie_actor')
            ->withPivot('character_name', 'order')
            ->withTimestamps();
    }

    public function blogs()
    {
        return $this->hasMany(Movieblog::class);
    }

    public static function syncWithTmdb($tmdbId)
    {
        $response = Http::get("https://api.themoviedb.org/3/movie/{$tmdbId}", [
            'api_key' => config('services.tmdb.key'),
            'append_to_response' => 'videos,credits',
        ]);

        if (! $response->successful()) {
            return null;
        }

        $data = $response->json();

        $trailerKey = collect($data['videos']['results'] ?? [])
            ->where('site', 'YouTube')
            ->where('type', 'Trailer')
            ->pluck('key')
            ->first();

        return self::updateOrCreate(
            ['tmdb_id' => $data['id']],
            [
                'title' => $data['title'] ?? null,
                'overview' => $data['overview'] ?? null,
                'poster_path' => $data['poster_path'] ?? null,
                'backdrop_path' => $data['backdrop_path'] ?? null,
                'release_date' => $data['release_date'] ?? null,
                'runtime' => $data['runtime'] ?? null,
                'vote_average' => $data['vote_average'] ?? 0,
                'vote_count' => $data['vote_count'] ?? 0,
                'popularity' => $data['popularity'] ?? 0,
                'trailer_key' => $trailerKey,
                'last_synced_at' => now(),
                'status' => 1,
            ]
        );
    }
}