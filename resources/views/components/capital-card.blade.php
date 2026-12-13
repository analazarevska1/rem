@props(['budget'])
@php
    use App\Support\Format;
    $share = fn (int $cents) => $budget['capital'] ? round(min(100, $cents / $budget['capital'] * 100), 2) : 0;
@endphp
<section class="card capital" data-capital aria-label="{{ __('app.capital.title') }}">
    <p class="label">{{ __('app.capital.free') }}</p>
    <p class="capital-free money" data-capital-free>{{ Format::money($budget['free']) }}</p>
    <div class="meter" role="img" aria-label="{{ __('app.capital.bar') }}">
        <span class="meter-invested" style="--w: {{ $share($budget['invested']) }}%"></span>
        <span class="meter-pending" style="--w: {{ $share($budget['pending']) }}%"></span>
        <span class="meter-placing" data-capital-placing style="--w: 0%"></span>
    </div>
    <dl class="capital-figures">
        <div><dt>{{ __('app.capital.agreed') }}</dt><dd class="money">{{ Format::money($budget['capital']) }}</dd></div>
        <div><dt><i class="key key-invested"></i>{{ __('app.capital.invested') }}</dt><dd class="money">{{ Format::money($budget['invested']) }}</dd></div>
        <div><dt><i class="key key-pending"></i>{{ __('app.capital.awaiting') }}</dt><dd class="money">{{ Format::money($budget['pending']) }}</dd></div>
    </dl>
</section>
