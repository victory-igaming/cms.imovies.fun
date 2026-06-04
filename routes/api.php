<?php

use App\Http\Controllers\Api\AdvertisementApiController;
use App\Http\Controllers\Api\MovieApiController;
use App\Http\Controllers\Api\SponsoredAdvertisementApiController;


use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Token Login
|--------------------------------------------------------------------------
*/
Route::post('/login-token', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $admin = Admin::where('email', $request->email)->first();

    if (! $admin || ! Hash::check($request->password, $admin->password)) {
        return response()->json([
            'message' => 'Unauthorized',
        ], 401);
    }

    $token = $admin
        ->createToken('admin-token')
        ->plainTextToken;

    return response()->json([
        'token' => $token,
    ]);
});

// Route::get('/movieblogs/{movieId}', [MovieApiController::class, 'blogs']);
// Route::get('/movies/tmdb/{tmdb_id}', [MovieApiController::class, 'showOrSync']);
// Route::get('/advertisement', [AdvertisementApiController::class, 'index']);
// Route::get('/blogs', [AdvertisementApiController::class, 'getBlogs']);
// Route::get('/movie', [AdvertisementApiController::class, 'getMovies']);
// Route::get('/movie/{id}', [AdvertisementApiController::class, 'getMoviesById']);
// Route::post('/track-ad', [AdvertisementApiController::class, 'trackAdPlay']);
/*
|--------------------------------------------------------------------------
| Protected API Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Route::get('/movies/tmdb/{tmdb_id}', [MovieApiController::class, 'showOrSync']);

    Route::get('/movieblogs/{movieId}', [MovieApiController::class, 'blogs']);
    Route::get('/movies/tmdb/{tmdb_id}', [MovieApiController::class, 'showOrSync']);
    Route::get('/advertisement', [AdvertisementApiController::class, 'index']);
    Route::get('/sponsored-advertisements', [SponsoredAdvertisementApiController::class, 'index']);

    
    Route::get('/blogs', [AdvertisementApiController::class, 'getBlogs']);
    Route::get('/movie', [AdvertisementApiController::class, 'getMovies']);
    Route::get('/movie/{id}', [AdvertisementApiController::class, 'getMoviesById']);
    Route::post('/track-ad', [AdvertisementApiController::class, 'trackAdPlay']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });


    

});
