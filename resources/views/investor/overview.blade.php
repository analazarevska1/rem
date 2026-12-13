@php use App\Support\Format; @endphp
<x-layout :title="__('app.overview.title')" page="overview">
    <x-capital-card :budget="$budget" />

    <section class="hello">
        <h1>{{ __('app.overview.greeting', ['name' => auth()->user()->name]) }}</h1>
        @if ($budget['free'] > 0)
            <p class="lead">{{ __('app.overview.free_text', ['amount' => Format::money($budget['free'])]) }}</p>
            <a class="btn" href="{{ route('invest') }}">{{ __('app.overview.invest_now') }}</a>
        @else
            <p class="lead">{{ __('app.overview.all_placed') }}</p>
        @endif
    </section>

    <div class="columns">
        <div>
            <section>
                <h2>{{ __('app.overview.where') }}</h2>
                @if ($holdings->isEmpty())
                    <p class="card pad muted">{{ __('app.overview.where_empty') }}</p>
                @else
                    <ul class="card rows">
                        @foreach ($holdings as $holding)
                            <x-holding :project="$holding['project']" :cents="$holding['cents']" />
                        @endforeach
                    </ul>
                @endif
            </section>

            <section>
                <div class="section-head"><h2>{{ __('app.overview.recent') }}</h2><a href="{{ route('investments.index') }}">{{ __('app.common.see_all') }}</a></div>
                @if ($recent->isEmpty())
                    <p class="card pad muted">{{ __('app.overview.no_requests') }}</p>
                @else
                    <ul class="card rows">
                        @foreach ($recent as $investment)
                            <x-request-row :investment="$investment" />
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        <aside>
            <section>
                <h2>{{ __('app.overview.weighted') }}</h2>
                <div class="card pad">
                    @if ($weighted !== null)
                        <p class="big money good">{{ Format::percent($weighted, true) }}</p>
                        <p class="muted small">{{ __('app.demo.return_note') }}</p>
                    @else
                        <p class="muted">{{ __('app.overview.weighted_empty') }}</p>
                    @endif
                </div>
            </section>
            @if ($grants->isNotEmpty())
                <section>
                    <h2>{{ __('app.overview.additions') }}</h2>
                    @include('investor.partials.grants', ['grants' => $grants])
                </section>
            @endif
        </aside>
    </div>

    @if ($suggestions->isNotEmpty())
        <section>
            <h2>{{ __('app.overview.suggested') }}</h2>
            <div class="grid">
                @foreach ($suggestions as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        </section>
    @endif
</x-layout>
