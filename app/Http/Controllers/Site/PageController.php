<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('site.home');
    }

    /** A page that is routed but not designed yet. */
    public function soon(string $page)
    {
        return view('site.soon', ['page' => $page]);
    }

    public function reminvest(Request $request)
    {
        $user = $request->user();

        return match (true) {
            $user === null => redirect()->route('login'),
            $user->isAdmin() => redirect()->route('admin.investors'),
            default => redirect()->route('overview'),
        };
    }
}
