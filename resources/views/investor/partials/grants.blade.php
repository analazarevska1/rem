@php use App\Support\Format; @endphp
<ul class="card rows">
    @foreach ($grants as $grant)
        <li class="row">
            <span class="row-main"><b>{{ Format::date($grant->created_at) }}</b>@if ($grant->note)<span class="muted">{{ $grant->note }}</span>@endif</span>
            <span class="row-end money good">+{{ Format::money($grant->amount_cents) }}</span>
        </li>
    @endforeach
</ul>
