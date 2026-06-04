<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Services\TmdbService; // Import your service

class SyncTrendingMovies extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
   // protected $signature = 'movies:sync-trending';
    protected $signature = 'movies:sync {type=popular}';

    /**
     * The console command description.
     *
     * @var string
     */
    //protected $description = 'Sync trending movies from TMDB to our local database';
    protected $description = 'Sync movies from TMDB (Types: popular, week, day)';

    /**
     * Execute the console command.
     */
    public function oldhandle(TmdbService $tmdbService) 
    {
        $type = $this->argument('type'); 
        
        // Define the mapping for your URLs
        $endpoints = [
            'popular' => "https://api.themoviedb.org/3/movie/popular",
            'week'    => "https://api.themoviedb.org/3/trending/movie/week",
            'day'     => "https://api.themoviedb.org/3/trending/movie/day",
        ];
    
        // 1. Get trending movie IDs from TMDB
        // Check if the requested type exists in our map
        if (!isset($endpoints[$type])) {
            $this->error("Invalid type! Use: popular, week, or day.");
            return;
        }
        /*
        $response = Http::get($endpoints[$type], [
            'api_key' => config('services.tmdb.key')
        ]); */

        $this->info("Fetching {$type} movies from TMDB...");
        $response = Http::get($endpoints[$type], [
            'api_key' => config('services.tmdb.key')
        ]);

        if ($response->successful()) {
            // 2. Loop through results and sync each one
            foreach ($response->json()['results'] as $item) {
                $tmdbService->syncMovie($item['id']);
                $this->info("Synced: " . $item['title']);
            }
            
            $this->info('Trending movies sync completed!');
        } else {
            $this->error('Failed to fetch data from TMDB.');
        }
    }

    public function handle(TmdbService $tmdbService) 
    {
        $this->info('Fetching popular movies from TMDB...');

        // Fetch popular movies list
        $response = Http::get("https://api.themoviedb.org/3/movie/popular", [
            'api_key' => config('services.tmdb.key')
        ]);

        if ($response->successful()) {
            $movies = $response->json()['results'];

            foreach ($movies as $movieData) {
                $this->info("Syncing details for: " . $movieData['title']);
                
                // This calls the "Deep Sync" we just wrote
                $tmdbService->syncEverything($movieData['id']);
            }

            $this->info('Full sync completed successfully!');
        }
    }
}