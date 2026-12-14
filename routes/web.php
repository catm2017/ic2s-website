<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
| IC2S site. Pages with content managed in the back-office (/admin) go
| through PageController; the others are plain Blade views. Route names
| are used by route() in the menu and for the active menu item.
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tracks', [PageController::class, 'tracks'])->name('tracks');
Route::get('/important-dates', [PageController::class, 'importantDates'])->name('important-dates');
Route::get('/committees', [PageController::class, 'committees'])->name('committees');
Route::get('/program', [PageController::class, 'program'])->name('program');

foreach (['about', 'call-for-papers', 'past-events', 'registration', 'venue', 'contact', 'credits'] as $page) {
    Route::view("/{$page}", "pages.{$page}")->name($page);
}

Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');
