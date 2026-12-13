@props(['value'])
<div class="progress-row">
    <div class="progress" role="progressbar" aria-label="{{ __('app.projects.progress') }}" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100"><span style="--w: {{ $value }}%"></span></div>
    <span class="progress-value">{{ $value }}%</span>
</div>
