<x-site.layout :title="__('app.site.nav.contact').' · REM Group'">
    <section class="contact wrap">
        <p class="eyebrow">{{ __('app.site.contact.eyebrow') }}</p>
        <h1>{{ __('app.site.contact.title') }}</h1>
        <div class="contact-grid">
            <div>
                <p class="contact-lead">{{ __('app.site.contact.text') }}</p>
                <dl class="contact-list">
                    <div><dt>{{ __('app.common.email') }}</dt><dd><a href="mailto:{{ config('rem.email') }}">{{ config('rem.email') }}</a></dd></div>
                    <div><dt>{{ __('app.site.contact.phone') }}</dt><dd><a href="tel:{{ str_replace(' ', '', config('rem.phone')) }}">{{ config('rem.phone') }}</a></dd></div>
                    <div><dt>{{ __('app.site.contact.where') }}</dt><dd>{{ __('app.site.address') }}</dd></div>
                    <div><dt>{{ __('app.site.contact.when') }}</dt><dd>{{ __('app.site.hours') }}</dd></div>
                </dl>
            </div>
            <form class="form" id="form" method="post" action="{{ route('site.contact.send') }}" novalidate>
                @csrf
                @if (session('sent'))
                    <p class="form-ok" role="status">{{ __('app.site.contact.sent') }}</p>
                @endif
                <label class="trap" aria-hidden="true">Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>

                @foreach (['name' => ['text', 'name', __('app.common.name')], 'email' => ['email', 'email', __('app.common.email')], 'phone' => ['tel', 'tel', __('app.site.contact.phone').' ('.__('app.common.optional').')']] as $field => [$type, $autocomplete, $label])
                    <div class="field">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" value="{{ old($field) }}" @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        @error($field) <p class="field-error" id="{{ $field }}-error">{{ $message }}</p> @enderror
                    </div>
                @endforeach

                <div class="field">
                    <label for="topic">{{ __('app.site.contact.topic') }}</label>
                    <select id="topic" name="topic">
                        @foreach ($topics as $topic)
                            <option value="{{ $topic }}" @selected(old('topic', $property ? 'home' : null) === $topic)>{{ __('app.site.contact.topics.'.$topic) }}</option>
                        @endforeach
                    </select>
                    @error('topic') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="message">{{ __('app.site.contact.message') }}</label>
                    <textarea id="message" name="message" rows="5" maxlength="3000" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message', $property ? __('app.site.contact.about_property', ['name' => __('app.site.property.'.$property)]) : '') }}</textarea>
                    @error('message') <p class="field-error" id="message-error">{{ $message }}</p> @enderror
                </div>

                <button class="button-dark" type="submit">{{ __('app.site.contact.send') }}</button>
            </form>
        </div>
    </section>
</x-site.layout>
