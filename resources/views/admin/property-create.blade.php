<x-layout :title="__('app.admin.add_title')" page="admin-add">
    <h1>{{ __('app.admin.add_title') }}</h1>
    <div class="card pad narrow">
        <p class="lead">{{ __('app.admin.add_soon') }}</p>
        <p class="muted">{{ __('app.admin.add_table') }}</p>
        <a class="btn ghost" href="{{ route('admin.properties') }}">{{ __('app.nav.properties') }}</a>
    </div>
</x-layout>
