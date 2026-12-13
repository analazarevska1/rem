@php
    use App\Support\Format;
    $title = $investment->title ?: __('app.requests.untitled', ['id' => $investment->id]);
@endphp
<x-layout :title="$title" page="request">
    <x-capital-card :budget="$budget" />
    <p><a href="{{ route('investments.index') }}">← {{ __('app.requests.title') }}</a></p>
    <div class="section-head">
        <h1>{{ $title }}</h1>
        <x-status-chip :status="$investment->status" />
    </div>
    <p class="big money">{{ Format::money($investment->total_cents) }}</p>
    <p class="muted">
        {{ __('app.requests.submitted') }}: {{ Format::date($investment->submitted_at) }}
        @if ($investment->reviewed_at) · {{ __('app.requests.reviewed') }}: {{ Format::date($investment->reviewed_at) }} @endif
    </p>

    @if ($investment->admin_note)
        <blockquote class="card pad"><p class="label">{{ __('app.requests.rem_note') }}</p><p>{{ $investment->admin_note }}</p></blockquote>
    @endif

    <div class="columns">
        <section>
            <h2>{{ __('app.requests.projects') }}</h2>
            <ul class="card rows">
                @foreach ($investment->items as $item)
                    <x-holding :project="$item->project" :cents="$item->amount_cents" />
                @endforeach
            </ul>
        </section>
        <aside>
            <section>
                <h2>{{ __('app.requests.mix') }}</h2>
                <div class="card pad"><x-mix :mix="$mix" /></div>
            </section>
            <section>
                <h2>{{ __('app.overview.weighted') }}</h2>
                <div class="card pad">
                    <p class="big money good">{{ Format::percent($weighted, true) }}</p>
                    <p class="muted small">{{ __('app.demo.return_note') }}</p>
                </div>
            </section>
        </aside>
    </div>

    @if ($investment->isPending())
        <div class="actions">
            <a class="btn" href="{{ route('investments.edit', $investment) }}">{{ __('app.requests.edit') }}</a>
            <form method="post" action="{{ route('investments.cancel', $investment) }}" data-confirm="{{ __('app.requests.cancel_confirm') }}">
                @csrf
                <button class="btn ghost danger" type="submit">{{ __('app.requests.cancel') }}</button>
            </form>
        </div>
    @endif
</x-layout>
