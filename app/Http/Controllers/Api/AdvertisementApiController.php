<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Advertisement;

class AdvertisementApiController extends Controller
{
    public function index()
    {
        // Use 'select' to get only the specific fields shown in your example
        $ads = Advertisement::select('id', 'title', 'videoUrl', 'duration')
                            ->where('status', 1) // Optional: only show active ads
                            ->get();

        return response()->json($ads);
    }
}
