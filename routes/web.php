<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserCotroller;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/search', SearchController::class);
Route::get('/tags/{tag:name}', TagController::class);

Route::controller(JobController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/jobs/{job}', 'show');
    Route::get('/jobs/create', 'create')->middleware('auth');
    Route::post('/jobs', 'store')->middleware('auth');
});


Route::controller(RegisteredUserCotroller::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/register', 'create');
        Route::post('/register', 'store');
    });

});

Route::controller(SessionController::class)->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('/login', 'create');
        Route::post('/login', 'store');
    });
    Route::delete('/logout', 'destroy')->middleware('auth');

});