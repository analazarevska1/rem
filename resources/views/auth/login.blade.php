<x-guest :title="__('app.auth.sign_in')">
    <h1>{{ __('app.auth.login_title') }}</h1>
    <p class="muted">{{ __('app.auth.login_intro') }}</p>
    <form method="post" action="{{ route('login') }}" class="stack">
        @csrf
        <label class="field"><span>{{ __('app.common.email') }}</span>
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus></label>
        <label class="field"><span>{{ __('app.common.password') }}</span>
            <input type="password" name="password" autocomplete="current-password" required></label>
        <button class="btn" type="submit">{{ __('app.auth.sign_in') }}</button>
    </form>
    <p class="muted small">{{ __('app.auth.no_signup') }}</p>
</x-guest>
