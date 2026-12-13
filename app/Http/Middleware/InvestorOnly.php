<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Admins have no capital of their own, so investor screens send them to the admin panel. */
class InvestorOnly
{
    public function handle(Request $request, Closure $next)
    {
        return $request->user()->isAdmin() ? redirect()->route('admin.investors') : $next($request);
    }
}
