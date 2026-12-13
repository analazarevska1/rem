<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public const LOCALES = ['mk', 'en'];

    public function handle(Request $request, Closure $next)
    {
        $locale = $request->cookie('locale');
        app()->setLocale(in_array($locale, self::LOCALES, true) ? $locale : config('app.locale'));

        return $next($request);
    }
}
