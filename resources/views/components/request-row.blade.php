@props(['investment'])
@php use App\Support\Format; @endphp
<li>
    <a class="row" href="{{ route('investments.show', $investment) }}">
        <span class="row-main">
            <b>{{ $investment->title ?: __('app.requests.untitled', ['id' => $investment->id]) }}</b>
            <span class="muted">{{ Format::date($investment->submitted_at) }} · {{ __('app.requests.projects_count', ['count' => $investment->items_count]) }}</span>
        </span>
        <span class="row-end"><span class="money">{{ Format::money($investment->total_cents) }}</span><x-status-chip :status="$investment->status" /></span>
    </a>
</li>
