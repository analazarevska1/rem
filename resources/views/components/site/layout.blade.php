@props(['title'])
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#E5DFD6">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('css/geologica.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <script type="module" src="{{ asset('js/site.js') }}"></script>
</head>
<body class="site">
<a class="skip" href="#main">{{ __('app.nav.skip') }}</a>
<x-site.header />
<main id="main">
    {{ $slot }}
</main>
<x-site.footer />
</body>
</html>
