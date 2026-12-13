<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <x-head :title="$title" />
</head>
<body class="app {{ $user->isAdmin() ? 'is-admin' : 'is-investor' }} page-{{ $page }}">
<a class="skip" href="#main">{{ __('app.nav.skip') }}</a>
<header class="topbar">
    <a class="brand" href="{{ route($user->isAdmin() ? 'admin.investors' : 'overview') }}">{{ __('app.brand') }}</a>
    <nav class="topnav" aria-label="{{ __('app.nav.main') }}">
        @foreach ($nav as $item)
            <a href="{{ route($item['route']) }}" @class(['is-current' => request()->routeIs($item['match'])]) @if (request()->routeIs($item['match'])) aria-current="page" @endif>
                {{ __($item['label']) }}
                @if (! empty($item['count']))<span class="count">{{ $item['count'] }}</span>@endif
            </a>
        @endforeach
    </nav>
    <div class="topbar-end">
        <x-lang-switch />
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="linklike" type="submit">{{ __('app.nav.logout') }}</button>
        </form>
    </div>
</header>

<main id="main" class="wrap">
    <x-flash />
    {{ $slot }}
    <p class="demo-note"><span class="chip">{{ __('app.demo.badge') }}</span> {{ __('app.demo.note') }}</p>
</main>

@unless ($user->isAdmin())
    <nav class="tabbar" aria-label="{{ __('app.nav.main') }}">
        @foreach ($nav as $item)
            <a href="{{ route($item['route']) }}" @class(['is-current' => request()->routeIs($item['match'])]) @if (request()->routeIs($item['match'])) aria-current="page" @endif>
                <x-nav-icon :name="$item['icon']" />
                <span>{{ __($item['label']) }}</span>
            </a>
        @endforeach
    </nav>
@endunless
</body>
</html>
