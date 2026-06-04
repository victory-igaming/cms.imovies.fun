<?php

namespace App\Http\Controllers;

use App\Models\Actor; // Changed from 'cr' to your actual Actor model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Paginate actors matching your blade layout configuration
        $actors = Actor::orderBy('created_at', 'desc')->paginate(15);
        return view('pages.actors.index', compact('actors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.actors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tmdb_id' => 'nullable|string|max:50',
            'biography' => 'nullable|string',
            'birthday' => 'nullable|date',
            'place_of_birth' => 'nullable|string|max:255',
            'profile_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle file uploads safely
        if ($request->hasFile('profile_path')) {
            $path = $request->file('profile_path')->store('actors', 'public');
            $validated['profile_path'] = $path;
        }

        Actor::create($validated);

        return redirect()->route('actors.index')
                         ->with('success', 'Actor profile created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Actor $actor)
    {
        return view('pages.actors.show', compact('actor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Actor $actor)
    {
        return view('pages.actors.edit', compact('actor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Actor $actor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tmdb_id' => 'nullable|string|max:50',
            'biography' => 'nullable|string',
            'birthday' => 'nullable|date',
            'place_of_birth' => 'nullable|string|max:255',
            'profile_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('profile_path')) {
            // Delete old profile image if it exists locally
            if ($actor->profile_path && Storage::disk('public')->exists($actor->profile_path)) {
                Storage::disk('public')->delete($actor->profile_path);
            }
            
            $path = $request->file('profile_path')->store('actors', 'public');
            $validated['profile_path'] = $path;
        }

        $actor->update($validated);

        return redirect()->route('actors.index')
                         ->with('success', 'Actor profile updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Actor $actor)
    {
        // Delete associated profile picture asset from storage if it's local
        if ($actor->profile_path && Storage::disk('public')->exists($actor->profile_path)) {
            Storage::disk('public')->delete($actor->profile_path);
        }

        $actor->delete();

        return redirect()->route('actors.index')
                         ->with('danger', 'Actor has been permanently removed from the database.');
    }
}