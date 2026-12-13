<x-layout :title="__('app.projects.title')" page="projects">
    <x-capital-card :budget="$budget" />
    <h1>{{ __('app.projects.title') }}</h1>
    <nav class="tabs">
        @foreach (['active', 'completed'] as $tab)
            <a href="{{ route('projects.index', ['status' => $tab]) }}" @class(['is-current' => $status === $tab])>{{ __('app.projects.'.$tab) }} <span>{{ $counts[$tab] ?? 0 }}</span></a>
        @endforeach
    </nav>
    <x-filters :categories="$categories" />
    <div class="grid">
        @foreach ($projects as $project)
            <x-project-card :project="$project" />
        @endforeach
    </div>
    <p class="card pad muted" data-no-match hidden>{{ __('app.invest.no_match') }}</p>
    <p class="muted small">{{ __('app.projects.target_note') }}</p>
</x-layout>
