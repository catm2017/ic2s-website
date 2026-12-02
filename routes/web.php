<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
| IC2S 2027 site. Each static page of the original HTML template is a
| Blade view in resources/views/pages; the route name is used by route()
| in the menu and for the active menu item.
*/
Route::view('/', 'pages.home')->name('home');

foreach ([
    'about', 'tracks', 'call-for-papers', 'important-dates', 'committees',
    'program', 'past-events', 'registration', 'venue', 'contact', 'credits',
] as $page) {
    Route::view("/{$page}", "pages.{$page}")->name($page);
}

Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');
