<x-layout :title="__('app.requests.title')" page="requests">
    <x-capital-card :budget="$budget" />
    <div class="section-head">
        <h1>{{ __('app.requests.title') }}</h1>
        <a class="btn" href="{{ route('invest') }}">{{ __('app.requests.new') }}</a>
    </div>
    @if ($investments->isEmpty())
        <p class="card pad muted">{{ __('app.requests.empty') }}</p>
    @else
        <ul class="card rows">
            @foreach ($investments as $investment)
                <x-request-row :investment="$investment" />
            @endforeach
        </ul>
    @endif
</x-layout>
