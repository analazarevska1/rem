<x-site.layout :title="__('app.site.title')">
    <section class="hero wrap">
        <h1>{{ __('app.site.hero.title') }}</h1>
        <p class="hero-sub">{{ __('app.site.hero.sub') }}</p>
        <p class="hero-pick">{{ __('app.site.hero.pick') }}</p>
        <div class="hero-arrows" aria-hidden="true"><span>↙</span><span>↘</span></div>
        <div class="windows">
            @foreach (['seek' => 'site.find', 'own' => 'site.owner'] as $key => $target)
                <a class="window" href="{{ route($target) }}">
                    <span class="window-view">
                        <img src="{{ asset("images/site/window-{$key}-dark.webp") }}" alt="" width="754" height="1050">
                        <img class="window-lit" src="{{ asset("images/site/window-{$key}-lit.webp") }}" alt="" width="754" height="1050">
                        <span class="window-band" aria-hidden="true"><span>{{ __('app.site.window.'.$key.'_short') }} →</span></span>
                    </span>
                    <span class="window-caption"><span>{{ __('app.site.window.'.$key) }}</span><span aria-hidden="true">→</span></span>
                </a>
            @endforeach
        </div>
        <p class="hero-lost">{{ __('app.site.hero.lost') }}</p>
        <a class="button-dark" href="#services">{{ __('app.site.hero.lost_button') }}</a>
    </section>

    <section class="services" id="services">
        <div class="wrap">
            <div class="intro">
                <p class="eyebrow">{{ __('app.site.services.eyebrow') }}</p>
                <div>
                    <h2>{{ __('app.site.services.title') }}</h2>
                    <p>{{ __('app.site.services.text') }}</p>
                </div>
            </div>
            @foreach (config('rem.services') as $key => $bullets)
                <article class="service">
                    <span class="service-number">0{{ $loop->iteration }}</span>
                    <h3>{{ __('app.site.services.'.$key.'.title') }}</h3>
                    <div>
                        <p class="service-lead">{{ __('app.site.services.'.$key.'.lead') }}</p>
                        @if ($bullets)
                            <ul>
                                @for ($i = 1; $i <= $bullets; $i++)
                                    <li>{{ __('app.site.services.'.$key.'.item'.$i) }}</li>
                                @endfor
                            </ul>
                            <p class="service-for">{{ __('app.site.services.'.$key.'.for') }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="transform">
        <div class="wrap transform-grid" data-transform>
            <div>
                <p class="eyebrow">{{ __('app.site.transform.eyebrow') }}</p>
                <h2>{{ __('app.site.transform.title') }}</h2>
                <p>{{ __('app.site.transform.text') }}</p>
                <div class="rooms">
                    @foreach (config('rem.rooms') as $room)
                        <button type="button" data-room="{{ $room }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">0{{ $loop->iteration }} / {{ __('app.site.room.'.$room) }}</button>
                    @endforeach
                </div>
            </div>
            <div>
                @foreach (config('rem.rooms') as $room)
                    <figure class="compare-room" data-panel="{{ $room }}" @unless ($loop->first) hidden @endunless>
                        <div class="slider">
                            <img src="{{ asset("images/site/after-{$room}.jpg") }}" alt="{{ __('app.site.room.'.$room) }} — {{ __('app.projects.after') }}" width="1344" height="756" loading="lazy">
                            <img class="slider-before" src="{{ asset("images/site/before-{$room}.jpg") }}" alt="{{ __('app.site.room.'.$room) }} — {{ __('app.projects.before') }}" width="1344" height="756" loading="lazy">
                            <span class="tag tag-before">{{ __('app.projects.before') }}</span>
                            <span class="tag tag-after">{{ __('app.projects.after') }}</span>
                            <span class="slider-handle" aria-hidden="true">↔</span>
                            <input type="range" min="0" max="100" value="50" aria-label="{{ __('app.site.transform.handle') }}">
                        </div>
                        <figcaption><strong>{{ __('app.site.room.'.$room) }}</strong><span>{{ __('app.site.room.'.$room.'_text') }}</span></figcaption>
                    </figure>
                @endforeach
                <p class="sample-note">{{ __('app.site.sample_photos') }}</p>
            </div>
        </div>
    </section>

    <section class="selected" data-carousel>
        <div class="wrap">
            <p class="eyebrow">{{ __('app.site.selected.eyebrow') }} / <span data-current>01</span> {{ __('app.site.selected.of') }} 0{{ count(config('rem.properties')) }}</p>
            <div class="selected-head">
                <h2>{{ __('app.site.selected.title') }}</h2>
                <div class="arrows">
                    <button type="button" data-step="-1" aria-label="{{ __('app.site.selected.previous') }}">←</button>
                    <button type="button" data-step="1" aria-label="{{ __('app.site.selected.next') }}">→</button>
                </div>
            </div>
            @foreach (config('rem.properties') as $property)
                <article class="slide" data-slide @unless ($loop->first) hidden @endunless>
                    <div class="slide-photo">
                        <img src="{{ asset("images/site/property-{$property['key']}.jpg") }}" alt="{{ __('app.site.property.'.$property['key']) }}" width="1344" height="756" loading="lazy">
                        <div class="slide-info">
                            <div>
                                <p class="slide-place">{{ __('app.site.property.'.$property['key'].'_place') }}</p>
                                <h3>{{ __('app.site.property.'.$property['key']) }}</h3>
                                <p class="slide-price">€{{ number_format($property['price'], 0, __('app.format.decimal'), __('app.format.thousands')) }}</p>
                            </div>
                            <ul>
                                <li>{{ $property['size'] }} m²</li>
                                <li>{{ $property['bed'] }} {{ __('app.site.selected.bed') }}</li>
                                <li>{{ $property['bath'] }} {{ __('app.site.selected.bath') }}</li>
                            </ul>
                        </div>
                    </div>
                    <a class="link-line" href="{{ route('site.contact', ['property' => $property['key']]) }}#form">{{ __('app.site.selected.enquire') }} <span aria-hidden="true">→</span></a>
                </article>
            @endforeach
            <p class="sample-note">{{ __('app.site.sample_listings') }}</p>
        </div>
    </section>

    <section class="why">
        <div class="wrap split-grid">
            <div class="why-side">
                <p class="eyebrow">{{ __('app.site.why.eyebrow') }}</p>
                <p class="why-base">{{ __('app.site.why.base') }}</p>
            </div>
            <div>
                <p class="statement">{{ __('app.site.why.statement') }}</p>
                <dl class="stats">
                    @foreach (config('rem.stats') as $key => $value)
                        <div><dt>{{ __('app.site.why.'.$key) }}</dt><dd>{{ $value }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <section class="how">
        <div class="wrap">
            <div class="split-grid how-head">
                <div>
                    <p class="eyebrow">{{ __('app.site.how.eyebrow') }}</p>
                    <p>{{ __('app.site.how.text') }}</p>
                </div>
                <h2>{{ __('app.site.how.title') }}</h2>
            </div>
            <ol class="steps">
                @foreach (['discover', 'define', 'deliver'] as $step)
                    <li>
                        <p class="step-top"><span>{{ __('app.site.how.'.$step) }}</span><span>/0{{ $loop->iteration }}</span></p>
                        <p class="step-number" aria-hidden="true">0{{ $loop->iteration }}</p>
                        <h3>{{ __('app.site.how.'.$step.'_title') }}</h3>
                        <p>{{ __('app.site.how.'.$step.'_text') }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="invest">
        <div class="wrap invest-grid">
            <div>
                <p class="eyebrow">REMINVEST</p>
                <h2>{{ __('app.site.invest.title') }}</h2>
            </div>
            <div>
                <p class="invest-lead">{{ __('app.site.invest.text') }}</p>
                <ol class="invest-points">
                    @foreach (['one', 'two', 'three'] as $point)
                        <li><span>0{{ $loop->iteration }}</span>{{ __('app.site.invest.'.$point) }}</li>
                    @endforeach
                </ol>
                <a class="link-line" href="{{ route('site.reminvest') }}">{{ __('app.site.invest.more') }} <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
</x-site.layout>
