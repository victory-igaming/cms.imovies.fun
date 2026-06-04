<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\MovieblogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ActorController;

use App\Http\Controllers\MovieUpdateController;
use App\Http\Controllers\SponsoredAdvertisementController;


Route::view('/', 'login'); 
Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminController::class, 'login'])->name('login.process');

//Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout'); 
Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware('auth:admin')->group(function () {

    // Dashboard route
    //Route::view('/dashboard', 'pages.dashboard')->name('dashboard');  
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    

    // Movie Advertisement routes
    Route::resource('adds', AdvertisementController::class)->names([
        'index' => 'adds.index',
        'create' => 'adds.create',
        'store' => 'adds.store',
        'show' => 'adds.show',
        'edit' => 'adds.edit',
        'update' => 'adds.update',
        'destroy' => 'adds.destroy',
        'report' => 'adds.report',
    ]);

     // Sponsor Advertisement routes
    Route::resource('sponsor', SponsoredAdvertisementController::class)->names([
    'index' => 'sponsor.index',
    'create' => 'sponsor.create',
    'store' => 'sponsor.store',
    'show' => 'sponsor.show',
    'edit' => 'sponsor.edit',
    'update' => 'sponsor.update',
    'destroy' => 'sponsor.destroy',
]);

    // Movie routes
    Route::resource('movies', MovieController::class)->names([
        'index' => 'movies.index',
        'create' => 'movies.create',
        'store' => 'movies.store',
        'show' => 'movies.show',
        'edit' => 'movies.edit',
        'update' => 'movies.update',
        'destroy' => 'movies.destroy',
    ]);

    // Actor routes
    Route::resource('actors', ActorController::class)->names([
        'index' => 'actors.index',
        'create' => 'actors.create',
        'store' => 'actors.store',
        'show' => 'actors.show',
        'edit' => 'actors.edit',
        'update' => 'actors.update',
        'destroy' => 'actors.destroy',
    ]);


    // Movieblog routes
    Route::resource('movieblogs', MovieBlogController::class)->names([
        'index' => 'movieblogs.index',
        'create' => 'movieblogs.create',
        'store' => 'movieblogs.store',
        'show' => 'movieblogs.show',
        'edit' => 'movieblogs.edit',
        'update' => 'movieblogs.update',
        'destroy' => 'movieblogs.destroy',
    ]);

    // Report routes
    Route::get('/reports/advertisement', [AdvertisementController::class, 'reports'])->name('reports.advertisement');
    Route::get('/reports/movieblogs', [MovieBlogController::class, 'reports'])->name('reports.movieblogs');
    Route::get('/reports/movies', [ReportController::class, 'movieReports'])->name('reports.movies');
    Route::get('/reports/advertisement-monthly', [AdvertisementController::class, 'getMonthlyReport'])->name('reports.advertisement-monthly');

     // update profile route
    Route::get('/profile', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');



    // Dashboard order update route
    Route::post('/update-dashboard-order', [DashboardController::class, 'updateOrder'])->name('dashboard.updateOrder');

    // Tokens routes
    Route::get('/settings/accesstokens', [AdminController::class, 'PersonalAccessTokens'])->name('settings.accesstokens'); 
    Route::delete('/settings/tokensdestroy/{id}', [AdminController::class, 'PersonalDestroyTokens'])->name('settings.tokensdestroy');


    Route::get('/settings/movies-update', [MovieUpdateController::class, 'index'])->name('settings.moviesupdate');
    Route::post('/settings/movies-update/run', [MovieUpdateController::class, 'run'])->name('settings.moviesupdate.run');


});
 

 



