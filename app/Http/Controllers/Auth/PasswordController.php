<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AccountService;
use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('auth.password');
    }

    public function update(Request $request, AccountService $accounts)
    {
        $data = $request->validate(
            [
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'required' => __('app.errors.required'),
                'current_password' => __('app.errors.current_password'),
                'min' => __('app.errors.password_min'),
                'confirmed' => __('app.errors.password_match'),
            ],
        );

        $request->user()->update(['password' => $data['password']]);
        $request->session()->regenerate();
        $accounts->endSessions($request->user(), $request->session()->getId());

        return back()->with('status', __('app.auth.password_changed'));
    }
}
