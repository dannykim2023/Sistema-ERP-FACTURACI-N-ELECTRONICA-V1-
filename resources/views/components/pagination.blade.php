@props([
    'from' => 1,
    'to' => 10,
    'total' => 0,
    'currentPage' => 1,
    'lastPage' => 1,
])

<div class="flex items-center justify-between px-4 py-3 border-t border-surface-100">
    <p class="text-sm text-surface-400">
        Mostrando <span class="font-medium text-surface-600">{{ $from }}</span>
        a <span class="font-medium text-surface-600">{{ min($to, $total) }}</span>
        de <span class="font-medium text-surface-600">{{ $total }}</span> registros
    </p>
    <div class="flex items-center gap-1">
        <button
            class="px-3 py-1.5 rounded-lg text-sm {{ $currentPage <= 1 ? 'text-surface-300 cursor-not-allowed' : 'text-surface-600 hover:bg-surface-100' }}"
            {{ $currentPage <= 1 ? 'disabled' : '' }}>
            Anterior
        </button>
        @for($i = 1; $i <= $lastPage; $i++)
            <button class="px-3 py-1.5 rounded-lg text-sm {{ $i === $currentPage ? 'bg-primary-500 text-white font-medium' : 'text-surface-600 hover:bg-surface-100' }}">
                {{ $i }}
            </button>
        @endfor
        <button
            class="px-3 py-1.5 rounded-lg text-sm {{ $currentPage >= $lastPage ? 'text-surface-300 cursor-not-allowed' : 'text-surface-600 hover:bg-surface-100' }}"
            {{ $currentPage >= $lastPage ? 'disabled' : '' }}>
            Siguiente
        </button>
    </div>
</div>
