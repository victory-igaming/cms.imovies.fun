<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Added for clarity
use Illuminate\Support\Facades\Log; // Added for logging
use App\Models\Movie;
use App\Models\Advertisement;
use App\Models\Movieblog;
use App\Models\Actor;
use App\Models\User; // <--- Add this

class DashboardController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index()
    {      

       return view('pages.dashboard', [
            'totalBlogs'  => Movieblog::count(),
            'activeAds'   => Advertisement::where('status', 'active')->count(), // Key is activeAds
            'totalUsers'  => User::count(),
            'totalMovies' => Movie::count(),
            'totalActors' => Actor::count(),
            'topMovies'   => Movie::orderBy('vote_average', 'desc')->take(5)->get(),         
            'admin'       => Auth::guard('admin')->user(),
        ]);   


    }

    /**
     * Update the draggable component order.
     */
   public function updateOrder(Request $request)
    {
        Log::info('New Dashboard Order:', $request->all());
        
        $admin = auth()->guard('admin')->user();
        if($admin) {
            $admin->update(['dashboard_order' => $request->order]);
            return response()->json(['status' => 'success']);
        }
        
        return response()->json(['status' => 'error'], 401);
    }

    public function sync(Request $request, TmdbService $tmdbService)
    {
        // Use the service method
        $data = $tmdbService->getMovieData($request->tmdb_id);

        if ($data) {
            // Logic to save $data to your 'movies' table...
            return response()->json(['message' => 'Synced ' . $data['title']]);
        }
    }
}