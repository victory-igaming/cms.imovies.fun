<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\MovieblogController;


Route::view('/', 'login'); 
Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminController::class, 'login'])->name('login.process');

//Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout'); 
Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware('auth:admin')->group(function () {

    // Dashboard route
    Route::view('/dashboard', 'pages.dashboard')->name('dashboard');   

    // Advertisement routes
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

     // update profile route
    Route::get('/profile', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');



    // Dashboard order update route
    Route::post('/update-dashboard-order', [DashboardController::class, 'updateOrder'])->name('dashboard.updateOrder');


});
 

 



