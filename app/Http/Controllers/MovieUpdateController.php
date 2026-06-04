<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class MovieUpdateController extends Controller
{
    public function index()
    {
        return view('pages.settings.moviesupdate');
    }

    public function run(Request $request)
    {
        try {
            Artisan::call('movies:sync day');
            Artisan::call('movies:sync week');
            Artisan::call('movies:sync popular');
            Artisan::call('movies:sync top');

            return back()->with('success', 'Movie database updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }
}