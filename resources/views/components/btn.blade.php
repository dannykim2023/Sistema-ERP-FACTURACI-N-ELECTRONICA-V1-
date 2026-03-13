@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'icon' => null,
])

@php
    $variants = [
        'primary' =>
            'bg-primary-500 text-white hover:bg-primary-600 shadow-sm shadow-primary-500/20 focus:ring-primary-500/30',
        'secondary' => 'bg-surface-100 text-surface-700 hover:bg-surface-200 focus:ring-surface-300/50',
        'success' => 'bg-green-500 text-white hover:bg-green-600 shadow-sm shadow-green-500/20 focus:ring-green-500/30',
        'danger' => 'bg-red-500 text-white hover:bg-red-600 shadow-sm shadow-red-500/20 focus:ring-red-500/30',
        'warning' => 'bg-amber-500 text-white hover:bg-amber-600 shadow-sm shadow-amber-500/20 focus:ring-amber-500/30',
        'outline' =>
            'bg-white text-surface-700 border border-surface-300 hover:bg-surface-50 focus:ring-surface-300/50',
        'ghost' => 'text-surface-600 hover:bg-surface-100 focus:ring-surface-300/30',
    ];
    $sizes = [
        'xs' => 'px-2.5 py-1 text-xs',
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-5 py-2.5 text-base',
    ];
    $classes =
        'inline-flex items-center justify-center gap-2 font-medium rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 cursor-pointer ' .
        ($variants[$variant] ?? $variants['primary']) .
        ' ' .
        ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <span class="w-4 h-4"><x-icon :name="$icon" /></span>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <span class="w-4 h-4"><x-icon :name="$icon" /></span>
        @endif
        {{ $slot }}
    </button>
@endif
