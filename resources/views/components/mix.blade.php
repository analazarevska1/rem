@props(['mix'])
@php use App\Support\Format; @endphp
<div class="mix">
    @foreach ($mix as $part)
        <span class="tone-{{ $part['category']->key }}" style="--w: {{ round($part['share'], 2) }}%"></span>
    @endforeach
</div>
<ul class="legend">
    @foreach ($mix as $part)
        <li><i class="key tone-{{ $part['category']->key }}"></i><span>{{ $part['category']->name }}</span><b class="money">{{ Format::percent($part['share']) }}</b></li>
    @endforeach
</ul>
