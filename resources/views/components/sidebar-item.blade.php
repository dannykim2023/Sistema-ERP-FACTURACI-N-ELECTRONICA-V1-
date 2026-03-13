@props(['icon', 'label', 'route'])

@php
    $isActive = false;
    try {
        $isActive = request()->routeIs($route . '*') || request()->routeIs($route);
    } catch (\Exception $e) {
        $isActive = false;
    }
@endphp

<a href="{{ route_exists($route) ? route($route) : '#' }}"
    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 group
        {{ $isActive
            ? 'bg-primary-500/15 text-primary-400'
            : 'text-surface-400 hover:bg-surface-800 hover:text-surface-200' }}">
    <span class="flex-shrink-0 w-5 h-5">
        <x-icon :name="$icon" />
    </span>
    <span class="whitespace-nowrap overflow-hidden" x-show="sidebarOpen" x-transition.opacity>{{ $label }}</span>
</a>
