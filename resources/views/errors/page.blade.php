<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <x-head :title="__('app.error_pages.e'.$code.'_title')" />
</head>
<body class="guest">
<main class="error-page card pad">
    <p class="label">{{ $code }}</p>
    <h1>{{ __('app.error_pages.e'.$code.'_title') }}</h1>
    <p class="muted">{{ __('app.error_pages.e'.$code.'_text') }}</p>
    <a class="btn" href="{{ url('/login') }}">{{ __('app.error_pages.back') }}</a>
</main>
</body>
</html>
