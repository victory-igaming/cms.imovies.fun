<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\AdStat;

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
            'video_file'    => 'required|mimes:mp4,mov,ogg,qt|max:51200', // 50MB Max
            'duration'      => 'nullable|string',
            'status'        => 'required|integer',
            'display_order' => 'nullable|integer',
            'trackinfo'     => 'nullable|string',
        ]);

        // 1. Handle File Upload
        if ($request->hasFile('video_file')) {
            // This stores the file in storage/app/public/adds
            $path = $request->file('video_file')->store('adds', 'public');
            // Add the path to the data array for the database
            $validated['videoUrl'] = $path;
        }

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
        'video_file'    => 'nullable|mimes:mp4,mov,ogg,qt|max:51200',
        'duration'      => 'nullable|string',
        'status'        => 'required|integer',
        'display_order' => 'nullable|integer',
    ]);


    // Handle File Update
        if ($request->hasFile('video_file')) {
            // Delete the OLD video file to save space
            if ($add->videoUrl) {
                Storage::disk('public')->delete($add->videoUrl);
            }
            
            // Store the NEW video
            $path = $request->file('video_file')->store('adds', 'public');
            $validated['videoUrl'] = $path;
        }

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

        // Delete the video file from the physical folder before deleting record
        if ($add->videoUrl) {
            Storage::disk('public')->delete($add->videoUrl);
        }

        // 2. Delete the record
        $add->delete();

        // 3. Redirect with a success message
        return redirect()->route('adds.index')->with('success', 'Advertisement deleted successfully!');
    }


 public function reports(Request $request)
{
    $availableDates = AdStat::selectRaw('DATE(played_at) as date')
        ->groupByRaw('DATE(played_at)')
        ->orderByDesc('date')
        ->pluck('date');

    $selectedDate = $request->get('date');

    if (!$selectedDate) {
        $selectedDate = $availableDates->first() ?? now()->toDateString();
    }

    $advertisements = Advertisement::withCount([
        'adStats as total_plays'
    ])
        ->orderByDesc('total_plays')
        ->paginate(10);

    $chartData = Advertisement::withCount([
        'adStats as total_plays'
    ])
        ->orderByDesc('total_plays')
        ->limit(5)
        ->get();

    $dailyChartData = AdStat::join(
            'advertisements',
            'ad_stats.advertisement_id',
            '=',
            'advertisements.id'
        )
        ->selectRaw('
            advertisements.title,
            COUNT(ad_stats.id) as total_plays
        ')
        ->whereDate('ad_stats.played_at', $selectedDate)
        ->groupBy('advertisements.id', 'advertisements.title')
        ->orderByDesc('total_plays')
        ->get();

    $movieChartData = AdStat::selectRaw('tmdb_id, COUNT(*) as total_plays')
        ->whereNotNull('tmdb_id')
        ->groupBy('tmdb_id')
        ->orderByDesc('total_plays')
        ->limit(10)
        ->get();

    return view('pages.reports.advertisement', compact(
        'advertisements',
        'chartData',
        'availableDates',
        'dailyChartData',
        'selectedDate',
        'movieChartData'
    ));
}


    public function getMonthlyReportOlds() {
        $report = AdStat::with('advertisement')
            ->selectRaw('advertisement_id, COUNT(*) as total_plays, SUM(duration_watched) as total_seconds')
            ->whereMonth('played_at', now()->month)
            ->groupBy('advertisement_id')
            ->get();

        return view('pages.reports.ads', compact('report'));
    }


    public function getMonthlyReport() {
        // 1. Get stats grouped by ad for the current month
        $report = AdStat::with('advertisement')
            ->selectRaw('advertisement_id, COUNT(*) as total_plays, SUM(duration_watched) as total_seconds')
            ->whereMonth('played_at', now()->month)
            ->whereYear('played_at', now()->year) // Highly recommended to avoid mixing years
            ->groupBy('advertisement_id')
            ->get();

        // 2. Map data specifically for the charts so Chart.js can read clean labels
        $chartData = $report->map(function ($stat) {
            return [
                'title' => $stat->advertisement->title ?? 'Deleted Ad (ID: ' . $stat->advertisement_id . ')',
                'total_plays' => $stat->total_plays,
                'total_seconds' => $stat->total_seconds,
            ];
        });

        // 3. New: Movie-wise Advertisement performance
        // $movieReport = AdStat::with(['movie', 'advertisement'])
        //     ->select('movie_id', 'advertisement_id', 
        //             \DB::raw('count(*) as total_plays'), 
        //             \DB::raw('sum(duration_watched) as total_seconds'))
        //     ->groupBy('movie_id', 'advertisement_id')
        //     ->orderBy('total_plays', 'desc')
        //     ->get();


        // 3. Updated: Movie-wise Advertisement performance linking tmdb_id explicitly
    $movieReport = AdStat::leftJoin('movies', 'ad_stats.tmdb_id', '=', 'movies.tmdb_id')
    ->with('advertisement')
    ->select(
        'ad_stats.tmdb_id',
        'ad_stats.advertisement_id',
        'movies.title as movie_title',
        \DB::raw('MAX(ad_stats.played_at) as latest_played_at'),
        \DB::raw('COUNT(ad_stats.id) as total_plays'),
        \DB::raw('COALESCE(SUM(ad_stats.duration_watched), 0) as total_seconds')
    )
    ->whereMonth('ad_stats.played_at', now()->month)
    ->whereYear('ad_stats.played_at', now()->year)
    ->groupBy(
        'ad_stats.tmdb_id',
        'ad_stats.advertisement_id',
        'movies.title'
    )
    ->orderByDesc('latest_played_at')
    ->get();

        return view('pages.reports.ads', compact('report', 'chartData', 'movieReport'));
    }


}
