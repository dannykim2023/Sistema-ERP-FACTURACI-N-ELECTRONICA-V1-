@props(['label', 'open' => true])

<div x-data="{ expanded: true }" class="mt-4">
    {{-- Section Title --}}
    <button @click="expanded = !expanded"
        class="flex items-center justify-between w-full px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-surface-500 hover:text-surface-300 transition-colors cursor-pointer"
        x-show="sidebarOpen" x-transition.opacity>
        <span>{{ $label }}</span>
        <svg class="w-3.5 h-3.5 transition-transform" :class="expanded ? 'rotate-0' : '-rotate-90'" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    {{-- Section Items --}}
    <div x-show="expanded" x-collapse class="space-y-0.5 mt-1">
        {{ $slot }}
    </div>
</div>
