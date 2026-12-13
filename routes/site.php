<?php

/*
 * THE PUBLIC WEBSITE.
 * Pages marked "soon" are routed but not designed yet: give each one its own
 * view and controller method when the design arrives.
 */

use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('site.home');

Route::get('/contact', [ContactController::class, 'show'])->name('site.contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('site.contact.send');

Route::get('/reminvest', [PageController::class, 'reminvest'])->name('site.reminvest');

foreach ([
    'services' => 'services',
    'properties' => 'properties',
    'about' => 'about',
    'find-a-home' => 'find',
    'list-your-property' => 'owner',
] as $path => $page) {
    Route::get("/{$path}", [PageController::class, 'soon'])->defaults('page', $page)->name("site.{$page}");
}
