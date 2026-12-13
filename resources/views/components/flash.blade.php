@if (session('status'))
    <p class="notice notice-good" role="status">{{ session('status') }}</p>
@endif
@if ($errors->any())
    <div class="notice notice-bad" role="alert">
        @foreach (array_unique($errors->all()) as $message)
            <p>{{ $message }}</p>
        @endforeach
    </div>
@endif
