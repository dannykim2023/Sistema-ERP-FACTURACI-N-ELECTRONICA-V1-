@props([
    'type' => 'info',
    'text' => null,
])

@php
    $types = [
        'info' => 'bg-blue-50 border-blue-200 text-blue-700',
        'success' => 'bg-green-50 border-green-200 text-green-700',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-700',
        'danger' => 'bg-red-50 border-red-200 text-red-700',
    ];
    $icons = [
        'info' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'success' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'warning' =>
            'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z',
        'danger' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
    ];
@endphp

<div
    {{ $attributes->merge(['class' => 'p-4 rounded-lg border text-sm flex items-center gap-3 ' . ($types[$type] ?? $types['info'])]) }}>
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons[$type] ?? $icons['info'] }}" />
    </svg>
    <span>{{ $text ?? $slot }}</span>
</div>
