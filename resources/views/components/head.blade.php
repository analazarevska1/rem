@props(['title'])
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#F6F2EC">
<meta name="robots" content="noindex">
<title>{{ $title }} · {{ __('app.brand') }}</title>
<link rel="preload" href="{{ asset('fonts/commissioner-cyrillic-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
@foreach (['fonts', 'tokens', 'base', 'components', 'layout', 'auth', 'pages', 'admin'] as $sheet)
<link rel="stylesheet" href="{{ asset("css/{$sheet}.css") }}">
@endforeach
<script type="module" src="{{ asset('js/app.js') }}"></script>
