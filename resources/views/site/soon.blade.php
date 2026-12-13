<x-site.layout :title="__('app.site.nav.'.$page).' · REM Group'">
    <section class="soon wrap">
        <p class="eyebrow">{{ __('app.site.soon.eyebrow') }}</p>
        <h1>{{ __('app.site.nav.'.$page) }}</h1>
        <p>{{ __('app.site.soon.text') }}</p>
        <a class="button-dark" href="{{ route('site.contact') }}">{{ __('app.site.footer.start') }}</a>
    </section>
</x-site.layout>
