<span class="langs" aria-label="{{ __('app.nav.language') }}">
    @foreach (['mk', 'en'] as $code)
        <a href="{{ route('lang', $code) }}" hreflang="{{ $code }}" @class(['is-current' => app()->getLocale() === $code])>{{ __('app.lang_'.$code) }}</a>
    @endforeach
</span>
