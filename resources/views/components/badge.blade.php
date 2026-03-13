@props(['text', 'color' => 'default'])

@php
    $colors = [
        'default' => 'bg-surface-100 text-surface-600',
        'primary' => 'bg-primary-50 text-primary-700',
        'success' => 'bg-green-50 text-green-700',
        'warning' => 'bg-amber-50 text-amber-700',
        'danger' => 'bg-red-50 text-red-700',
        'info' => 'bg-sky-50 text-sky-700',
    ];
@endphp

<span
    {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . ($colors[$color] ?? $colors['default'])]) }}>
    {{ $text ?? $slot }}
</span>
