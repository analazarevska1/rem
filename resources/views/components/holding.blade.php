@props(['project', 'cents'])
@php use App\Support\Format; @endphp
<li>
    <a class="row" href="{{ route('projects.show', $project) }}">
        <img src="{{ $project->imageUrl('thumb') }}" alt="{{ __('app.photo.project', ['project' => $project->name]) }}" width="300" height="200" loading="lazy">
        <span class="row-main"><b>{{ $project->name }}</b><span class="muted">{{ $project->location }}</span></span>
        <span class="row-end money">{{ Format::money($cents) }}</span>
    </a>
</li>
