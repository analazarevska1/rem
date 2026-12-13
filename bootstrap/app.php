<?php

use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\EnsureActive;
use App\Http\Middleware\InvestorOnly;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // The public website lives in its own route file (see CONNECT.md).
        then: fn () => Route::middleware('web')->group(__DIR__.'/../routes/site.php'),
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [SetLocale::class, EnsureActive::class]);
        $middleware->alias(['admin' => AdminOnly::class, 'investor' => InvestorOnly::class]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('overview'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
