<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all advertisements from the database
        $advertisements =  Advertisement::orderBy('display_order', 'asc')->paginate(10);    
        
        return view('pages.advertisement.index', compact('advertisements')); 
    }

   
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.advertisement.create');  
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'category'      => 'required|integer',
            'description'   => 'nullable|string',
            'videoUrl'      => 'nullable|url',
            'duration'      => 'nullable|string',
            'status'        => 'required|integer',
            'display_order' => 'nullable|integer',
            'trackinfo'     => 'nullable|string',
        ]);

        Advertisement::create($validated);

        return redirect()->route('adds.index')->with('success', 'Advertisement created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Advertisement $advertisement)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */   
    public function edit($id)
    {
        $add = Advertisement::findOrFail($id);
        return view('pages.advertisement.edit', compact('add'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $add = Advertisement::findOrFail($id);

    $validated = $request->validate([
        'title'         => 'required|string|max:255',
        'category'      => 'required|integer',
        'description'   => 'nullable|string',
        'videoUrl'      => 'nullable|string',
        'duration'      => 'nullable|string',
        'status'        => 'required|integer',
        'display_order' => 'nullable|integer',
    ]);

    $add->update($validated);

    return redirect()->route('adds.index')->with('success', 'Advertisement updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // 1. Find the advertisement by ID
        $add = Advertisement::findOrFail($id);

        // 2. Delete the record
        $add->delete();

        // 3. Redirect with a success message
        return redirect()->route('adds.index')->with('success', 'Advertisement deleted successfully!');
    }


    public function reports()
    {
        $advertisements = Advertisement::orderBy('display_order', 'asc')->paginate(10);
        
        // Data for the Chart
        $chartData = Advertisement::select('title', 'addplaycount')
                        ->orderBy('addplaycount', 'desc')
                        ->limit(5)
                        ->get();

        return view('pages.reports.advertisement', compact('advertisements', 'chartData'));
    }


}
