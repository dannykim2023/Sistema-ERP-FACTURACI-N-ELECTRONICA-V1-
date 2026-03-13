@props([
    'title' => '',
    'value' => '',
    'icon' => '',
    'color' => 'primary',
    'trend' => '',
    'trendValue' => '',
    'href' => '',
])

@php
$colors = [
    'primary' => 'bg-primary-50 text-primary-600',
    'success' => 'bg-green-50 text-green-600',
    'warning' => 'bg-amber-50 text-amber-600',
    'danger' => 'bg-red-50 text-red-600',
    'info' => 'bg-blue-50 text-blue-600',
    'neutral' => 'bg-surface-100 text-surface-600',
];

$iconColors = [
    'primary' => 'bg-primary-100 text-primary-600',
    'success' => 'bg-green-100 text-green-600',
    'warning' => 'bg-amber-100 text-amber-600',
    'danger' => 'bg-red-100 text-red-600',
    'info' => 'bg-blue-100 text-blue-600',
    'neutral' => 'bg-surface-200 text-surface-600',
];

$bgColor = $colors[$color] ?? $colors['primary'];
$iconBg = $iconColors[$color] ?? $iconColors['primary'];
@endphp

<a href="{{ $href }}" class="block p-5 bg-white rounded-xl border border-surface-200/60 hover:border-primary-200/60 hover:shadow-sm hover:shadow-primary-500/5 transition-all group">
    <div class="flex items-start justify-between">
        <div class="flex-1">
            <p class="text-sm font-medium text-surface-500">{{ $title }}</p>
            <p class="mt-2 text-2xl font-bold text-surface-800">{{ $value }}</p>
            @if($trend)
            <div class="mt-2 flex items-center gap-1">
                @if($trend === 'up')
                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                </svg>
                <span class="text-xs font-medium text-green-600">{{ $trendValue }}</span>
                @elseif($trend === 'down')
                <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
                <span class="text-xs font-medium text-red-600">{{ $trendValue }}</span>
                @endif
            </div>
            @endif
        </div>
        @if($icon)
        <div class="w-11 h-11 rounded-lg {{ $iconBg }} flex items-center justify-center flex-shrink-0">
            <x-icon :name="$icon" class="w-5 h-5" />
        </div>
        @endif
    </div>
</a>
