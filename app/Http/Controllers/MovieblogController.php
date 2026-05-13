<?php

namespace App\Http\Controllers;

use App\Models\Movieblog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieblogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Movieblog::orderBy('created_at', 'desc')->paginate(10);
        return view('pages.movieblog.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.movieblog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required',
            'category'     => 'nullable|string',
            'director'     => 'nullable|string',
            'genre'        => 'nullable|string',
            'release_date' => 'nullable|string',
            'profit'       => 'nullable|string',
            'author'       => 'nullable|string',
            'status'       => 'required|integer',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('blogs', 'public');
        }

        Movieblog::create($validated);

        return redirect()->route('movieblog.index')->with('success', 'Blog post created successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $blog = Movieblog::findOrFail($id);
        return view('pages.movieblog.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $blog = Movieblog::findOrFail($id);

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required',
            'category'     => 'nullable|string',
            'director'     => 'nullable|string',
            'genre'        => 'nullable|string',
            'release_date' => 'nullable|string',
            'profit'       => 'nullable|string',
            'author'       => 'nullable|string',
            'status'       => 'required|integer',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if new one is uploaded
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $validated['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($validated);

        return redirect()->route('movieblog.index')->with('success', 'Blog post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $blog = Movieblog::findOrFail($id);

        // Delete associated image file
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()->route('movieblogs.index')->with('success', 'Blog post deleted successfully!');
    }

     public function reports()
    {
        $blogs = Movieblog::orderBy('created_at', 'desc')->paginate(10);
        
        // Data for the Chart
        $chartData = Movieblog::select('title', 'status')
                        ->orderBy('status', 'desc')
                        ->limit(5)
                        ->get();

        return view('pages.reports.movieblogs', compact('blogs', 'chartData'));
    }
}