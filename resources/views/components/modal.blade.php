@props([
    'id' => 'modal',
    'title' => '',
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'max-w-md',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
        'full' => 'max-w-6xl',
    ];
    $maxW = $sizes[$size] ?? $sizes['md'];
@endphp

<div x-data="{ show: false }" x-show="show" x-on:open-modal-{{ $id }}.window="show = true"
    x-on:close-modal-{{ $id }}.window="show = false" x-on:keydown.escape.window="show = false"
    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;" id="{{ $id }}">
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-surface-900/50 backdrop-blur-sm" @click="show = false"></div>

    {{-- Modal Content --}}
    <div class="relative bg-white rounded-2xl shadow-2xl shadow-surface-500/10 w-full {{ $maxW }} max-h-[90vh] overflow-hidden animate-slide-up"
        @click.stop>
        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-surface-100">
            <h2 class="text-lg font-semibold text-surface-800" x-text="modalTitle || '{{ $title }}'">{{ $title }}</h2>
            <button @click="show = false"
                class="p-1.5 rounded-lg hover:bg-surface-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="px-6 py-5 overflow-y-auto max-h-[calc(90vh-8rem)]">
            {{ $slot }}
        </div>

        {{-- Footer --}}
        @isset($footer)
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-surface-100 bg-surface-50/50">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
