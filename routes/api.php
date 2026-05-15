<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdvertisementApiController;
use App\Models\Admin;


//Route::get('/advertisement', [AdvertisementApiController::class, 'index']);

// Only users with a valid token can enter here
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/advertisement', [AdvertisementApiController::class, 'index']);
    Route::get('/blogs', [AdvertisementApiController::class, 'getBlogs']);
    Route::get('/movie', [AdvertisementApiController::class, 'getMovies']);
    Route::get('/movie/{id}', [AdvertisementApiController::class, 'getMoviesById']);

    // Route to track ad performance
    Route::post('/track-ad', [AdvertisementApiController::class, 'trackAdPlay']);

});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/login-token', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $admin = Admin::where('email', $request->email)->first();

    if (! $admin || ! Hash::check($request->password, $admin->password)) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // Create the token
    $token = $admin->createToken('admin-token')->plainTextToken;

    return response()->json(['token' => $token]);
});
