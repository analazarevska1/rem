@php
    use App\Support\Format;
    $title = $investment ? __('app.invest.edit_title') : __('app.invest.title');
    $sendKey = $investment ? 'app.invest.save' : 'app.invest.send';
@endphp
<x-layout :title="$title" page="invest">
    <x-capital-card :budget="$budget" />

    <div class="section-head">
        <h1>{{ $title }}</h1>
        <a href="{{ route('investments.index') }}">{{ __('app.requests.title') }}</a>
    </div>
    <p class="muted">{{ __('app.invest.intro') }}</p>

    <x-filters :categories="$categories" />

    <form method="post" action="{{ $investment ? route('investments.update', $investment) : route('invest.store') }}"
          data-builder data-budget="{{ $budget['free'] }}" data-capital="{{ $budget['capital'] }}"
          data-money="{{ __('app.format.money') }}" data-thousands="{{ __('app.format.thousands') }}" data-decimal="{{ __('app.format.decimal') }}"
          data-send="{{ __($sendKey) }}" data-free-label="{{ __('app.invest.still_free') }}" data-over-label="{{ __('app.invest.over_by') }}">
        @csrf
        @if ($investment) @method('put') @endif

        <label class="field narrow"><span>{{ __('app.invest.request_name') }} <small class="muted">({{ __('app.common.optional') }})</small></span>
            <input type="text" name="title" maxlength="80" value="{{ old('title', $investment?->title) }}" placeholder="{{ __('app.invest.name_placeholder') }}"></label>

        <div class="grid">
            @foreach ($projects as $project)
                @php $value = old('amounts.'.$project->id, $amounts[$project->id] ?? ''); @endphp
                <article @class(['card pick', 'is-chosen' => (int) $value > 0 || $preselected === $project->slug]) data-filter-item data-pick
                         data-category="{{ $project->category->key }}" data-search="{{ mb_strtolower($project->name.' '.$project->location_en.' '.$project->location_mk) }}"
                         @if ($preselected === $project->slug) data-preselected @endif>
                    <img src="{{ $project->imageUrl('card') }}" alt="{{ __('app.photo.project', ['project' => $project->name]) }}" width="760" height="507" loading="lazy">
                    <div class="tile-body">
                        <p class="label">{{ $project->category->name }}</p>
                        <h3><a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a></h3>
                        <p class="muted">{{ $project->location }}</p>
                        <p class="tile-return">{{ __('app.projects.target_short', ['value' => Format::percent($project->target_return, true)]) }}</p>
                        <label class="field euro">
                            <span class="sr-only">{{ __('app.invest.amount_for', ['project' => $project->name]) }}</span>
                            <b aria-hidden="true">{{ __('app.format.currency') }}</b>
                            <input type="number" name="amounts[{{ $project->id }}]" value="{{ $value }}" min="0" step="1" inputmode="numeric" data-amount>
                        </label>
                        <button type="button" class="linklike" data-add-rest>{{ __('app.invest.add_rest') }}</button>
                    </div>
                </article>
            @endforeach
        </div>
        <p class="card pad muted" data-no-match hidden>{{ __('app.invest.no_match') }}</p>
        <p class="muted small">{{ __('app.projects.target_note') }}</p>

        <div class="dock card">
            <div class="dock-figures">
                <p><span class="label">{{ __('app.invest.placed') }}</span><b class="money" data-placed>{{ Format::money(0) }}</b></p>
                <p data-free-box><span class="label" data-free-title>{{ __('app.invest.still_free') }}</span><b class="money" data-free>{{ Format::money($budget['free']) }}</b></p>
            </div>
            <div class="progress dock-progress"><span data-dock-bar style="--w: 0%"></span></div>
            <div class="dock-actions">
                <button type="button" class="btn ghost" data-spread>{{ __('app.invest.spread') }}</button>
                <button type="submit" class="btn" data-send-button>{{ __($sendKey, ['amount' => Format::money(0)]) }}</button>
            </div>
        </div>
    </form>
</x-layout>
