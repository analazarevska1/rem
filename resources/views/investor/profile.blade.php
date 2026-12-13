@php use App\Support\Format; @endphp
<x-layout :title="__('app.profile.title')" page="profile">
    <x-capital-card :budget="$budget" />
    <h1>{{ __('app.profile.title') }}</h1>

    <div class="columns even">
        <div>
            <section class="card pad">
                <dl class="facts">
                    <div><dt>{{ __('app.common.name') }}</dt><dd>{{ auth()->user()->name }}</dd></div>
                    <div><dt>{{ __('app.common.email') }}</dt><dd>{{ auth()->user()->email }}</dd></div>
                    <div><dt>{{ __('app.profile.capital') }}</dt><dd class="money">{{ Format::money($budget['capital']) }}</dd></div>
                </dl>
                <a class="btn ghost" href="{{ route('password.edit') }}">{{ __('app.auth.change_password') }}</a>
            </section>

            <section>
                <h2>{{ __('app.profile.visibility') }}</h2>
                <form method="post" action="{{ route('profile.update') }}" class="card pad stack">
                    @csrf @method('put')
                    <label class="choice"><input type="radio" name="is_anonymous" value="1" @checked(auth()->user()->is_anonymous)><span>{{ __('app.profile.anonymous') }}</span></label>
                    <label class="choice"><input type="radio" name="is_anonymous" value="0" @checked(! auth()->user()->is_anonymous)><span>{{ __('app.profile.visible') }}</span></label>
                    <p class="muted small">{{ __('app.profile.private_note') }}</p>
                    <button class="btn" type="submit">{{ __('app.profile.save') }}</button>
                </form>
            </section>
        </div>
        <section>
            <h2>{{ __('app.profile.additions') }}</h2>
            @include('investor.partials.grants', ['grants' => $grants])
        </section>
    </div>
</x-layout>
