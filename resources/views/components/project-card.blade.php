@props(['project'])
@php use App\Support\Format; @endphp
<a class="card tile" href="{{ route('projects.show', $project) }}" data-filter-item
   data-category="{{ $project->category->key }}" data-search="{{ mb_strtolower($project->name.' '.$project->location_en.' '.$project->location_mk) }}">
    <img src="{{ $project->imageUrl('card') }}" alt="{{ __('app.photo.project', ['project' => $project->name]) }}" width="760" height="507" loading="lazy">
    <div class="tile-body">
        <p class="label">{{ $project->category->name }}</p>
        <h3>{{ $project->name }}</h3>
        <p class="muted">{{ $project->location }}</p>
        <p class="tile-return">{{ __('app.projects.target_short', ['value' => Format::percent($project->target_return, true)]) }}</p>
        <x-progress :value="$project->progress" />
    </div>
</a>
