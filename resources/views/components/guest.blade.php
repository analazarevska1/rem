@props(['title'])
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <x-head :title="$title" />
</head>
<body class="guest">
<main class="split">
    <figure class="split-photo">
        <img src="{{ asset('images/projects/vodno-villas.jpg') }}" alt="{{ __('app.photo.login') }}" width="1100" height="619" loading="lazy">
    </figure>
    <section class="split-form">
        <div class="split-head">
            <span class="brand">{{ __('app.brand') }}</span>
            <x-lang-switch />
        </div>
        <div class="split-body">
            <x-flash />
            {{ $slot }}
        </div>
        <p class="demo-note"><span class="chip">{{ __('app.demo.badge') }}</span> {{ __('app.demo.note') }}</p>
    </section>
</main>
</body>
</html>
