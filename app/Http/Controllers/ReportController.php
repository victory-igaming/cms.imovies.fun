<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TmdbService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Movie;
use App\Models\Actor;

class ReportController extends Controller
{
    public function movieReports()
    {
        // Stats for Top 5 Movies based on Vote Average or Popularity
        $topMovies = Movie::orderBy('vote_average', 'desc')->take(5)->get();

        return view('pages.reports.movies', [
            'topMovies' => $topMovies,
            'totalMovies' => Movie::count(),
            'totalActors' => Actor::count(),
            // Get paginated movies with their actors count
            'movies' => Movie::withCount('actors')->paginate(10),
        ]);
    }
}
