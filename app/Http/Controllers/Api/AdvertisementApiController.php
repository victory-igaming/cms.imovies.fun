<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

use App\Models\Advertisement;
use App\Models\Movieblog;
use App\Models\Movie;
use App\Models\AdStat;

class AdvertisementApiController extends Controller
{
    public function index()
    {
        // Use 'select' to get only the specific fields shown in your example
        $ads = Advertisement::select('id', 'title', 'videoUrl', 'duration')
                            ->where('status', 1)
                            ->inRandomOrder() // Randomize the order of active ads
                        //  ->limit(3) // | only 3 random active ads
                            ->get()
                            ->map(function($ad) {
                                 $filename = basename($ad->videoUrl);
                                // Convert storage path to full URL
                               // $ad->videoUrl = $ad->videoUrl ? asset('storage/' . $ad->videoUrl) : null;
                                //$ad->videoUrl = "https://cms.imovies.fun/storage/" . $filename;
								$ad->videoUrl = asset(Storage::url($ad->videoUrl));
								 
                                return $ad;
                            });

        return response()->json($ads);
    }


    /**
     * Get Movie Blogs
     */
    public function getBlogs()
    {
        // Eager load the related movie title if needed
        $blogs = Movieblog::with('movie:id,title')
                          ->latest()
                          ->get()
                          ->map(function($blog) {
                              // Assuming blogs have images
                              $blog->image = $blog->image ? asset('storage/' . $blog->image) : null;
                              return $blog;
                          });

        return response()->json($blogs);
    }


    /**
     * Get Movies List
     */
    public function getMovies()
    {
        $movies = Movie::select('id', 'title', 'poster_path', 'vote_average', 'release_date')
                      ->orderBy('created_at', 'desc')
                       ->get()
                       ->map(function($movie) {
                            $filename = basename($movie->poster_path);
                           //$movie->poster_path = $movie->poster_path ? asset('storage/' . $movie->poster_path) : null;
                            $movie->poster_path = "https://image.tmdb.org/t/p/w92/" . $filename;
                           return $movie;
                       });

        return response()->json($movies);
    }

    /**
     * Get Movie Details by ID from TMDB
     */
    public function getMoviesById(Request $request, $id)
    {
        // 1. Pull the API key from your .env
        $apiKey = env('TMDB_API_KEY');
        
        // 2. Prepare the query parameters (like append_to_response=videos,credits)
        $params = [
            'api_key' => $apiKey,
            'language' => 'en-US', // Optional: can be made dynamic
        ];

        if ($request->has('append_to_response')) {
            $params['append_to_response'] = $request->query('append_to_response');
        }

        // 3. Make the request to TMDB
        $response = Http::get("https://api.themoviedb.org/3/movie/{$id}", $params);

        // 4. Return the data or an error if not found
        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json([
            'message' => 'Movie not found on TMDB',
            'status' => $response->status()
        ], $response->status());
    }


    public function getMoviesByIdLocal(Request $request, $id)
{
    // 1. Find the movie in your local database
    $movie = Movie::find($id);

    if (!$movie) {
        return response()->json(['message' => 'Movie not found in our database'], 404);
    }

    // 2. Build the TMDB-style structure manually
    $filename = basename($movie->poster_path);
    
    $data = [
        "adult" => false,
        "backdrop_path" => $movie->backdrop_path ?? null, // Assuming you have this column
        "belongs_to_collection" => null,
        "budget" => 0,
        "genres" => [
            ["id" => 28, "name" => "Action"] // You can make this dynamic if you have a genres table
        ],
        "homepage" => "",
        "id" => (int)$movie->id,
        "imdb_id" => $movie->imdb_id ?? "",
        "origin_country" => ["US"],
        "original_language" => "en",
        "original_title" => $movie->title,
        "overview" => $movie->overview ?? "No description available.",
        "popularity" => 0,
        "poster_path" => "https://image.tmdb.org/t/p/w92/" . $filename,
        "production_companies" => [],
        "production_countries" => [],
        "release_date" => $movie->release_date,
        "revenue" => 0,
        "runtime" => $movie->runtime ?? 0,
        "status" => "Released",
        "tagline" => "",
        "title" => $movie->title,
        "video" => false,
        "vote_average" => (float)$movie->vote_average,
        "vote_count" => (int)$movie->vote_count ?? 0,
        
        // 3. Adding the nested 'recommendations' block to match your example
        "recommendations" => [
                "page" => 1,
                "results" => Movie::where('id', '!=', $id)->limit(5)->get()->map(function($rec) {
                    return [
                        "id" => $rec->id,
                        "title" => $rec->title,
                        "poster_path" => "https://image.tmdb.org/t/p/w92/" . basename($rec->poster_path),
                        "vote_average" => $rec->vote_average
                    ];
                }),
                "total_pages" => 1,
                "total_results" => 5
            ]
    ];

    return response()->json($data);
}





public function trackAdPlayStop(Request $request) {
    $validated = $request->validate([
        'ad_id'    => 'required|exists:advertisements,id',
        'duration' => 'required|integer',
        'movie_id' => 'required|integer',
        'tmdb_id' => 'required|integer', // or 'nullable|integer'
        'viewer_id' => 'required|integer', // or 'nullable|integer'
    ]);

    AdStat::create([
        'advertisement_id' => $request->ad_id,
        'movie_id' => $request->movie_id,
        'tmdb_id' => $request->tmdb_id,
        'viewer_id' => $request->viewer_id,
        'played_at' => now(),
        'duration_watched' => $request->duration,
    ]);

    return response()->json(['status' => 'success']);
}

public function trackAdPlay(Request $request) {
    $validated = $request->validate([
        'ad_id'    => 'required|exists:advertisements,id',
        'duration' => 'required|integer',
        'movie_id' => 'required|integer',
        'tmdb_id'  => 'nullable|integer',
        'viewer_id' => 'required|string', // or 'nullable|integer'
    ]);

    $movie = Movie::find($validated['tmdb_id']);

    AdStat::create([
        'advertisement_id' => $validated['ad_id'],
        'movie_id'         => $movie ? $movie->id : 0,
        'tmdb_id'          => $validated['tmdb_id'] ?? 0,
        'viewer_id'        => $validated['viewer_id'],
        'played_at'        => now(),
        'duration_watched' => $validated['duration'],
    ]);

    return response()->json(['status' => 'success'], 201);
}


}
