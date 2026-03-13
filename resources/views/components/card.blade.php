@props(['title' => null, 'subtitle' => null, 'padding' => true, 'actions' => null])

<div
    {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-surface-200/60 shadow-sm shadow-surface-200/30']) }}>
    @if ($title || $actions)
        <div class="flex items-center justify-between px-5 py-4 border-b border-surface-100">
            <div>
                @if ($title)
                    <h3 class="text-sm font-semibold text-surface-800">{{ $title }}</h3>
                @endif
                @if ($subtitle)
                    <p class="text-xs text-surface-400 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if ($actions)
                <div class="flex items-center gap-2">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif
    <div class="{{ $padding ? 'p-5' : '' }}">
        {{ $slot }}
    </div>
</div>
