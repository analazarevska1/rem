@props(['categories'])
<div class="filters" data-filters>
    <label class="field">
        <span class="sr-only">{{ __('app.common.search_label') }}</span>
        <input type="search" placeholder="{{ __('app.common.search') }}" data-filter-search>
    </label>
    <label class="field">
        <span class="sr-only">{{ __('app.common.category') }}</span>
        <select data-filter-category>
            <option value="">{{ __('app.common.all_categories') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->key }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
</div>
