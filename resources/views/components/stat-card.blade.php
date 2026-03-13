@props(['value', 'label', 'icon' => null, 'trend' => null, 'trendUp' => true, 'color' => 'primary'])

@php
    $colorClasses = [
        'primary' => 'bg-primary-50 text-primary-600',
        'success' => 'bg-green-50 text-green-600',
        'warning' => 'bg-amber-50 text-amber-600',
        'danger' => 'bg-red-50 text-red-600',
        'info' => 'bg-sky-50 text-sky-600',
    ];
    $iconBg = $colorClasses[$color] ?? $colorClasses['primary'];
@endphp

<div
    class="bg-white rounded-xl border border-surface-200/60 shadow-sm shadow-surface-200/30 p-5 hover:shadow-md transition-shadow duration-300 group">
    <div class="flex items-start justify-between">
        <div class="flex-1">
            <p class="text-xs font-medium text-surface-400 uppercase tracking-wider">{{ $label }}</p>
            <p class="text-2xl font-bold text-surface-900 mt-2 tracking-tight">{{ $value }}</p>
            @if ($trend)
                <div class="flex items-center gap-1 mt-2">
                    @if ($trendUp)
                        <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 17l9.2-9.2M17 17V7H7" />
                        </svg>
                        <span class="text-xs font-medium text-green-600">{{ $trend }}</span>
                    @else
                        <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 7l-9.2 9.2M7 7v10h10" />
                        </svg>
                        <span class="text-xs font-medium text-red-600">{{ $trend }}</span>
                    @endif
                    <span class="text-xs text-surface-400">vs ayer</span>
                </div>
            @endif
        </div>
        @if ($icon)
            <div
                class="w-11 h-11 rounded-xl {{ $iconBg }} flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                <span class="w-5 h-5"><x-icon :name="$icon" /></span>
            </div>
        @endif
    </div>
</div>
