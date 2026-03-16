@props([
    'icon' => 'document-text',
    'title' => 'No hay registros',
    'description' => 'Aún no hay datos para mostrar.',
    'actionLabel' => null,
    'actionHref' => null,
    'actionClick' => null,
])

<div class="flex flex-col items-center justify-center py-16 text-center">
    <div class="w-16 h-16 rounded-2xl bg-surface-100 flex items-center justify-center mb-4">
        <x-icon :name="$icon" class="w-8 h-8 text-surface-300" />
    </div>
    <h3 class="text-sm font-semibold text-surface-600 mb-1">{{ $title }}</h3>
    <p class="text-xs text-surface-400 max-w-xs mb-5">{{ $description }}</p>
    @if($actionLabel && $actionHref)
        <a href="{{ $actionHref }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-primary-500 text-white text-sm font-medium rounded-lg hover:bg-primary-600 transition-colors shadow-sm shadow-primary-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            {{ $actionLabel }}
        </a>
    @elseif($actionLabel && $actionClick)
        <button @click="{{ $actionClick }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-primary-500 text-white text-sm font-medium rounded-lg hover:bg-primary-600 transition-colors shadow-sm shadow-primary-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            {{ $actionLabel }}
        </button>
    @endif
</div>
