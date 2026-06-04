<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Movie;
use App\Models\Actor;

class TmdbService {
    protected $baseUrl = "https://api.themoviedb.org/3";

    public function syncMovie($tmdbId) {
        // Fetch details from TMDB
        $response = Http::get("{$this->baseUrl}/movie/{$tmdbId}", [
            'api_key' => config('services.tmdb.key'),
            'append_to_response' => 'videos'
        ]);

        if ($response->successful()) {
            $data = $response->json();

            // Extract the YouTube Trailer key
            $trailer = collect($data['videos']['results'] ?? [])
                ->where('site', 'YouTube')
                ->where('type', 'Trailer')
                ->first();

            // Update or Create in your database
            return Movie::updateOrCreate(
                ['tmdb_id' => $data['id']], // Unique identifier
                [
                    'title' => $data['title'],
                    'overview' => $data['overview'],
                    'poster_path' => $data['poster_path'],
                    'release_date' => $data['release_date'],
                    'vote_average' => $data['vote_average'],
                    'trailer_key' => $trailer['key'] ?? null,
                    'video_url' => "https://vidlink.pro/movie/{$data['id']}",
                    'last_synced_at' => now(),
                ]
            );
        }
    }


    public function syncMovieWithCast($tmdbId) {
        $response = Http::get("{$this->baseUrl}/movie/{$tmdbId}", [
            'api_key' => config('services.tmdb.key'),
            'append_to_response' => 'credits,recommendations'
        ]);

        if ($response->successful()) {
            $data = $response->json();

            // 1. Save/Update the Movie
            $movie = Movie::updateOrCreate(
                ['tmdb_id' => $data['id']],
                [
                    'title' => $data['title'],
                    'overview' => $data['overview'],
                    'poster_path' => $data['poster_path'],
                    'video_url' => "https://vidlink.pro/movie/{$data['id']}",
                ]
            );

            // 2. Sync Cast (Actors)
            $cast = collect($data['credits']['cast'])->take(10); // Take top 10 actors
            
            $actorIds = [];
            foreach ($cast as $person) {
                $actor = Actor::updateOrCreate(
                    ['tmdb_id' => $person['id']],
                    [
                        'name' => $person['name'],
                        'profile_path' => $person['profile_path']
                    ]
                );
                
                // Prepare data for the pivot table
                $actorIds[$actor->id] = [
                    'character_name' => $person['character'],
                    'order' => $person['order']
                ];
            }

            // This attaches actors to the movie in the database
            $movie->actors()->sync($actorIds);

            return $movie;
        }


    }

   public function syncEverything($tmdbId) {
        // Fetch movie + credits + videos
        $response = Http::get("{$this->baseUrl}/movie/{$tmdbId}", [
            'api_key' => config('services.tmdb.key'),
            'append_to_response' => 'videos,credits'
        ]);

        if (!$response->successful()) return null;
        
        $data = $response->json();

        // 1. Extract the YouTube Trailer key
        $trailerKey = collect($data['videos']['results'] ?? [])
            ->where('site', 'YouTube')
            ->where('type', 'Trailer')
            ->first()['key'] ?? null;

        // 2. Update or Create the Movie
        $movie = Movie::updateOrCreate(
            ['tmdb_id' => $data['id']],
            [
                'title'          => $data['title'],
                'overview'       => $data['overview'],
                'poster_path'    => $data['poster_path'],
                'release_date'   => $data['release_date'] ?: null, // Handle empty dates
                'vote_average'   => $data['vote_average'],
                'trailer_key'    => $trailerKey,
                'video_url'      => "https://vidlink.pro/movie/{$data['id']}",
                'last_synced_at' => now(),
            ]
        );

        // 3. Sync Actors (Cast)
        $cast = collect($data['credits']['cast'] ?? [])->take(12);
        $syncData = [];

        foreach ($cast as $item) {
            $actor = Actor::updateOrCreate(
                ['tmdb_id' => $item['id']],
                [
                    'name'         => $item['name'], 
                    'profile_path' => $item['profile_path']
                ]
            );

            // Match your movie_actor schema: character_name and order
            $syncData[$actor->id] = [
                'character_name' => $item['character'],
                'order'          => $item['order']
            ];
        }

        // Use sync() to ensure the pivot table is always up to date
        $movie->actors()->sync($syncData);

        return $movie;
    }
}