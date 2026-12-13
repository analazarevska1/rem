@props(['name'])
<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
    @case('home')<path d="M4 10.5 12 4l8 6.5V20h-5v-6H9v6H4z"/>@break
    @case('invest')<circle cx="12" cy="12" r="8.5"/><path d="M12 8v8M8 12h8"/>@break
    @case('projects')<path d="M4 20V7l7-3v16M11 9h9v11M3 20h18M7 9v1M7 13v1M15 13h1M15 16.5h1"/>@break
    @case('analytics')<path d="M5 20v-7M12 20V5M19 20v-10"/>@break
    @case('profile')<circle cx="12" cy="8.5" r="3.5"/><path d="M5 20c.8-4 3.500-6 7-6s6.200 2 7 6"/>@break
@endswitch
</svg>
