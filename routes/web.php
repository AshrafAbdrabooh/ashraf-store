<?php


use App\Http\Controllers\PageController;
use App\Http\Controllers\PerfumeController;
use Illuminate\Support\Facades\Route;



Route::controller(PageController::class)->group(function () {
    Route::get('/home', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/offers', 'pages.offers')->name('offers');


Route::resource('perfumes', PerfumeController::class)->only(['index', 'show']);


Route::fallback(function () {
    return response()->view('errors.fallback', [], 404);
});