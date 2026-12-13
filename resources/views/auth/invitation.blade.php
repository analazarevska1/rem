<x-guest :title="__('app.auth.create_password')">
    <h1>{{ __('app.auth.invitation_title', ['name' => $user->name]) }}</h1>
    @if ($user->isAdmin())
        <p class="lead">{{ __('app.auth.admin_invite') }}</p>
    @endif
    <p class="muted">{{ __('app.auth.invitation_intro') }}</p>
    <form method="post" action="{{ route('invitation.store', $token) }}" class="stack">
        @csrf
        <label class="field"><span>{{ __('app.common.email') }}</span>
            <input type="email" value="{{ $user->email }}" autocomplete="username" readonly></label>
        <label class="field"><span>{{ __('app.auth.choose_password') }}</span>
            <input type="password" name="password" autocomplete="new-password" minlength="8" required>
            <small class="muted">{{ __('app.auth.password_hint') }}</small></label>
        <label class="field"><span>{{ __('app.auth.confirm_password') }}</span>
            <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required></label>
        <button class="btn" type="submit">{{ __('app.auth.create_password') }}</button>
    </form>
</x-guest>
