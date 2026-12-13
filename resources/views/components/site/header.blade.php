<header class="top wrap">
    <a class="top-logo" href="{{ route('site.home') }}">
        <img src="{{ asset('images/site/logo.svg') }}" alt="REM Group" width="111" height="34">
    </a>
    <nav class="top-nav" aria-label="{{ __('app.nav.main') }}">
        @foreach (['services', 'properties', 'about', 'contact', 'reminvest'] as $item)
            <a href="{{ route('site.'.$item) }}" @if (request()->routeIs('site.'.$item)) aria-current="page" @endif>{{ __('app.site.nav.'.$item) }}</a>
        @endforeach
        <x-lang-switch />
    </nav>
</header>
