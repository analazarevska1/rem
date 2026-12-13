@php
    use App\Support\Format;
    $topReturn = $categories->max('historical_return') ?: 1;
    $topProject = $byProject->max('cents') ?: 1;
    $topMonth = $months->max('cents') ?: 1;
@endphp
<x-layout :title="__('app.analytics.title')" page="analytics">
    <x-capital-card :budget="$budget" />
    <h1>{{ __('app.analytics.title') }}</h1>

    <div class="columns even">
        <section>
            <h2>{{ __('app.analytics.mix') }}</h2>
            <div class="card pad">
                @if ($mix->isEmpty())
                    <p class="muted">{{ __('app.analytics.mix_empty') }}</p>
                @else
                    <x-mix :mix="$mix" />
                    <p class="label">{{ __('app.analytics.yours') }}</p>
                    <p class="big money good">{{ Format::percent($weighted, true) }}</p>
                    <p class="muted small">{{ __('app.analytics.mix_note') }} {{ __('app.demo.return_note') }}</p>
                @endif
            </div>
        </section>

        <section>
            <h2>{{ __('app.analytics.past_return') }}</h2>
            <div class="card pad">
                <ul class="bars">
                    @foreach ($categories as $category)
                        <li>
                            <span>{{ $category->name }}</span><b class="money good">{{ Format::percent($category->historical_return, true) }}</b>
                            <div class="progress"><span class="tone-{{ $category->key }}" style="--w: {{ round($category->historical_return / $topReturn * 100, 1) }}%"></span></div>
                        </li>
                    @endforeach
                </ul>
                <p class="muted small">{{ __('app.demo.return_note') }}</p>
            </div>
        </section>

        <section>
            <h2>{{ __('app.analytics.by_project') }}</h2>
            <div class="card pad">
                @if ($byProject->isEmpty())
                    <p class="muted">{{ __('app.analytics.mix_empty') }}</p>
                @else
                    <ul class="bars">
                        @foreach ($byProject as $row)
                            <li>
                                <span>{{ $row['project']->name }}</span><b class="money">{{ Format::money($row['cents']) }}</b>
                                <div class="progress"><span class="tone-{{ $row['project']->category->key }}" style="--w: {{ round($row['cents'] / $topProject * 100, 1) }}%"></span></div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <section>
            <h2>{{ __('app.analytics.over_time') }}</h2>
            <div class="card pad">
                <ol class="months">
                    @foreach ($months as $month)
                        <li>
                            <span class="months-value money">{{ $month['cents'] ? Format::money($month['cents']) : '' }}</span>
                            <span class="months-bar" style="--h: {{ round($month['cents'] / $topMonth * 100, 1) }}%"></span>
                            <span class="muted small">{{ Format::month($month['month']) }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
            <h2>{{ __('app.analytics.by_status') }}</h2>
            <ul class="card rows">
                @foreach ($counts as $status => $n)
                    <li class="row"><span class="row-main"><x-status-chip :status="$status" /></span><span class="row-end money">{{ $n }}</span></li>
                @endforeach
            </ul>
        </section>
    </div>
</x-layout>
