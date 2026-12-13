<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\InvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    public function __construct(private InvitationService $invitations) {}

    public function show(string $token)
    {
        return view('auth.invitation', ['user' => $this->invitations->resolve($token), 'token' => $token]);
    }

    public function store(Request $request, string $token)
    {
        $this->invitations->resolve($token);

        $data = $request->validate(
            ['password' => ['required', 'string', 'min:8', 'confirmed']],
            ['required' => __('app.errors.required'), 'min' => __('app.errors.password_min'), 'confirmed' => __('app.errors.password_match')],
        );

        $this->invitations->accept($token, $data['password']);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', __('app.auth.password_set'));
    }
}
