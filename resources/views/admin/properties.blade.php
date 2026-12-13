@php use App\Support\Format; @endphp
<x-layout :title="__('app.admin.properties_title')" page="admin-properties">
    <h1>{{ __('app.admin.properties_title') }}</h1>
    <p class="notice">{{ __('app.admin.readonly') }}</p>
    <div class="card table-wrap">
        <table>
            <thead><tr>
                <th>{{ __('app.admin.property') }}</th><th>{{ __('app.common.category') }}</th><th>{{ __('app.admin.state') }}</th>
                <th class="num">{{ __('app.projects.invested') }}</th><th class="num">{{ __('app.projects.target_value') }}</th>
                <th class="num">{{ __('app.projects.target_return') }}</th><th class="num">{{ __('app.projects.progress') }}</th>
            </tr></thead>
            <tbody>
            @foreach ($projects as $project)
                <tr>
                    <td><div class="media"><img src="{{ $project->imageUrl('thumb') }}" alt="{{ __('app.photo.project', ['project' => $project->name]) }}" width="300" height="200" loading="lazy"><div><b>{{ $project->name }}</b><span class="muted">{{ $project->location }}</span></div></div></td>
                    <td>{{ $project->category->name }}</td>
                    <td>{{ __('app.project_status.'.$project->status) }}</td>
                    <td class="num money">{{ Format::money($project->invested) }}</td>
                    <td class="num money">{{ Format::money($project->target_value) }}</td>
                    <td class="num money">{{ Format::percent($project->target_return, true) }}</td>
                    <td class="num">{{ $project->progress }}%</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
