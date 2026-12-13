<footer class="foot">
    <div class="wrap">
        <div class="foot-actions">
            <a class="foot-mail" href="mailto:{{ config('rem.email') }}"><span>{{ config('rem.email') }}</span><span aria-hidden="true">→</span></a>
            <a class="foot-start" href="{{ route('site.contact') }}"><span>{{ __('app.site.footer.start') }}</span><span aria-hidden="true">→</span></a>
        </div>
        <div class="foot-cols">
            <div class="foot-about">
                <img src="{{ asset('images/site/logo-light.svg') }}" alt="REM Group" width="132" height="40" loading="lazy">
                <p>{{ __('app.site.footer.about') }}</p>
            </div>
            <div>
                <h2>{{ __('app.site.footer.explore') }}</h2>
                <ul>
                    @foreach (['home', 'services', 'properties', 'about'] as $item)
                        <li><a href="{{ route('site.'.$item) }}">{{ __('app.site.nav.'.$item) }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2>{{ __('app.site.footer.here') }}</h2>
                <ul>
                    @foreach (['find', 'owner', 'contact', 'reminvest'] as $item)
                        <li><a href="{{ route('site.'.$item) }}">{{ __('app.site.nav.'.$item) }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2>{{ __('app.site.footer.contact') }}</h2>
                <ul>
                    <li><a href="mailto:{{ config('rem.email') }}">{{ config('rem.email') }}</a></li>
                    <li><a href="tel:{{ str_replace(' ', '', config('rem.phone')) }}">{{ config('rem.phone') }}</a></li>
                    <li>{{ __('app.site.address') }}</li>
                    <li class="foot-dim">{{ __('app.site.hours') }}</li>
                </ul>
            </div>
            <div>
                <h2>{{ __('app.site.footer.follow') }}</h2>
                <ul>
                    @foreach (['instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook'] as $key => $network)
                        @if (config('rem.'.$key))
                            <li><a href="{{ config('rem.'.$key) }}" target="_blank" rel="noopener">{{ $network }} ↗</a></li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="foot-base">
            <span>© {{ date('Y') }} REM Group</span>
            <span>{{ __('app.site.footer.rights') }}</span>
            <a href="#main">{{ __('app.site.footer.top') }} ↑</a>
        </div>
    </div>
</footer>
