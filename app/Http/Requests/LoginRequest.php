<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private const ATTEMPTS = 5;

    public function rules(): array
    {
        return ['email' => ['required', 'string', 'email'], 'password' => ['required', 'string']];
    }

    public function messages(): array
    {
        return ['required' => __('app.errors.required'), 'email' => __('app.errors.email')];
    }

    public function authenticate(): void
    {
        $key = Str::lower((string) $this->input('email')).'|'.$this->ip();

        if (RateLimiter::tooManyAttempts($key, self::ATTEMPTS)) {
            throw ValidationException::withMessages(['email' => __('app.errors.throttled', ['seconds' => RateLimiter::availableIn($key)])]);
        }

        $credentials = [
            'email' => Str::lower((string) $this->input('email')),
            'password' => (string) $this->input('password'),
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($key);
            throw ValidationException::withMessages(['email' => __('app.errors.bad_login')]);
        }

        RateLimiter::clear($key);
    }
}
