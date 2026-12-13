<?php

/* The investor portal and admin panel. The public website is in routes/site.php. */

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Investor;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', LocaleController::class)->whereIn('locale', ['mk', 'en'])->name('lang');

Route::middleware('guest')->group(function () {
    Route::get('/login', [Auth\LoginController::class, 'show'])->name('login');
    Route::post('/login', [Auth\LoginController::class, 'store'])->middleware('throttle:20,1');
});

// Not "guest": an admin testing the link in the same browser must be able to open it.
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/invitation/{token}', [Auth\InvitationController::class, 'show'])->name('invitation.show');
    Route::post('/invitation/{token}', [Auth\InvitationController::class, 'store'])->name('invitation.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [Auth\LoginController::class, 'destroy'])->name('logout');
    Route::get('/password', [Auth\PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [Auth\PasswordController::class, 'update'])->name('password.update');

    Route::middleware('investor')->group(function () {
        Route::get('/overview', Investor\OverviewController::class)->name('overview');
        Route::get('/invest', [Investor\InvestmentController::class, 'create'])->name('invest');
        Route::post('/invest', [Investor\InvestmentController::class, 'store'])->name('invest.store');
        Route::get('/investments', [Investor\InvestmentController::class, 'index'])->name('investments.index');
        Route::get('/investments/{id}', [Investor\InvestmentController::class, 'show'])->whereNumber('id')->name('investments.show');
        Route::get('/investments/{id}/edit', [Investor\InvestmentController::class, 'edit'])->whereNumber('id')->name('investments.edit');
        Route::put('/investments/{id}', [Investor\InvestmentController::class, 'update'])->whereNumber('id')->name('investments.update');
        Route::post('/investments/{id}/cancel', [Investor\InvestmentController::class, 'cancel'])->whereNumber('id')->name('investments.cancel');
        Route::get('/projects', [Investor\ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}', [Investor\ProjectController::class, 'show'])->name('projects.show');
        Route::get('/analytics', Investor\AnalyticsController::class)->name('analytics');
        Route::get('/profile', [Investor\ProfileController::class, 'show'])->name('profile');
        Route::put('/profile', [Investor\ProfileController::class, 'update'])->name('profile.update');
    });

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/investors');
        Route::get('/investors', [Admin\InvestorController::class, 'index'])->name('investors');
        Route::post('/investors', [Admin\InvestorController::class, 'store'])->name('investors.store');
        Route::post('/investors/{user}/capital', [Admin\InvestorController::class, 'addCapital'])->name('investors.capital');
        Route::post('/investors/{user}/resend', [Admin\InvestorController::class, 'resend'])->name('investors.resend');
        Route::post('/investors/{user}/toggle', [Admin\InvestorController::class, 'toggle'])->name('investors.toggle');
        Route::get('/requests', [Admin\RequestController::class, 'index'])->name('requests');
        Route::post('/requests/{investment}', [Admin\RequestController::class, 'review'])->name('requests.review');
        Route::get('/properties', [Admin\PropertyController::class, 'index'])->name('properties');
        Route::get('/properties/create', [Admin\PropertyController::class, 'create'])->name('properties.create');
    });
});
