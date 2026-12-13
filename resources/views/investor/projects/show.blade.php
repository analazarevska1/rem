@php use App\Support\Format; @endphp
<x-layout :title="$project->name" page="project">
    <x-capital-card :budget="$budget" />
    <p><a href="{{ route('projects.index', ['status' => $project->status]) }}">← {{ __('app.projects.title') }}</a></p>
    <img class="hero" src="{{ $project->imageUrl() }}" alt="{{ __('app.photo.project', ['project' => $project->name]) }}" width="1100" height="619" loading="lazy">

    <p class="label">{{ $project->category->name }} · {{ __('app.project_status.'.$project->status) }}</p>
    <h1>{{ $project->name }}</h1>
    <p class="muted">{{ $project->location }}</p>

    <div class="columns">
        <div>
            <section>
                <h2>{{ __('app.projects.about') }}</h2>
                <p>{{ $project->description }}</p>
            </section>
            @if ($project->gallery)
                <section>
                    <h2>{{ __('app.projects.photos') }}</h2>
                    @foreach ($project->gallery as $file)
                        <img class="photo" src="{{ asset('images/projects/'.$file) }}" alt="{{ __('app.photo.extra', ['project' => $project->name]) }}" width="1100" height="619" loading="lazy">
                    @endforeach
                </section>
            @endif
        </div>
        <aside>
            <section class="card pad">
                <dl class="facts">
                    <div><dt>{{ __('app.projects.invested') }}</dt><dd class="money">{{ Format::money($project->invested) }}</dd></div>
                    <div><dt>{{ __('app.projects.target_value') }}</dt><dd class="money">{{ Format::money($project->target_value) }}</dd></div>
                    <div><dt>{{ __('app.projects.target_return') }}</dt><dd class="money good">{{ Format::percent($project->target_return, true) }}</dd></div>
                </dl>
                <p class="label">{{ __('app.projects.progress') }}</p>
                <x-progress :value="$project->progress" />
                <p class="muted small">{{ __('app.projects.target_note') }}</p>
                @if ($project->isActive())
                    <a class="btn block" href="{{ route('invest', ['project' => $project->slug]) }}">{{ __('app.projects.invest_here') }}</a>
                @else
                    <p class="muted">{{ __('app.projects.closed') }}</p>
                @endif
            </section>
        </aside>
    </div>

    @if ($project->before_image)
        <section>
            <h2>{{ __('app.projects.before_after') }}</h2>
            <div class="compare">
                <figure>
                    <img class="photo" src="{{ asset('images/projects/'.$project->before_image) }}" alt="{{ __('app.photo.before', ['project' => $project->name]) }}" width="1100" height="619" loading="lazy">
                    <figcaption>{{ __('app.projects.before') }}</figcaption>
                </figure>
                <figure>
                    <img class="photo" src="{{ $project->imageUrl() }}" alt="{{ __('app.photo.project', ['project' => $project->name]) }}" width="1100" height="619" loading="lazy">
                    <figcaption>{{ __('app.projects.after') }}</figcaption>
                </figure>
            </div>
        </section>
    @endif
</x-layout>
