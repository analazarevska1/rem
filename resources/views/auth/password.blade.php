<x-layout :title="__('app.auth.change_password')" page="password">
    <h1>{{ __('app.auth.change_password') }}</h1>
    <form method="post" action="{{ route('password.update') }}" class="card pad stack narrow">
        @csrf @method('put')
        <label class="field"><span>{{ __('app.auth.current_password') }}</span>
            <input type="password" name="current_password" autocomplete="current-password" required></label>
        <label class="field"><span>{{ __('app.auth.choose_password') }}</span>
            <input type="password" name="password" autocomplete="new-password" minlength="8" required>
            <small class="muted">{{ __('app.auth.password_hint') }}</small></label>
        <label class="field"><span>{{ __('app.auth.confirm_password') }}</span>
            <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required></label>
        <button class="btn" type="submit">{{ __('app.auth.change_password') }}</button>
    </form>
</x-layout>
