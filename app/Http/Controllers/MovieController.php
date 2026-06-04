<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\Movieblog;

class MovieController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::orderBy('created_at', 'desc')->paginate(10);
        return view('pages.movies.index', compact('movies'));
    }

/**
     * Show the form for creating a new movie.
     */
    public function create()
    {
        $movies = Movie::all();
    
        return view('pages.movies.create', compact('movies'));
    }

    /**
     * Store a newly created movie in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'tmdb_id'      => 'nullable|integer',
            'overview'     => 'required|string',
            'director'     => 'nullable|string|max:255',
            'genre'        => 'nullable|string|max:255',
            'release_date' => 'nullable|date',
            'vote_average' => 'nullable|numeric|between:0,10',
            'runtime'      => 'nullable|integer',
            'status'       => 'required|boolean',
            'poster_path'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 2. Handle File Upload
        if ($request->hasFile('poster_path')) {
            // Stores in storage/app/public/posters
            $path = $request->file('poster_path')->store('posters', 'public');
            $validated['poster_path'] = $path;
        }

        // 3. Create Movie
        Movie::create($validated);

        // 4. Redirect with Success Message
        return redirect()->route('movies.index')
            ->with('success', 'Movie created successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {


        return redirect()->route('movies.index')->with('danger', 'Movie Cant remove!');
    }

    public function blogs($movieId)
    {
        $blogs = Movieblog::where('tmdb_id', $movieId)
            ->where('status', 1)
            ->latest()
            ->get();

        return response()->json($blogs);
    }
}