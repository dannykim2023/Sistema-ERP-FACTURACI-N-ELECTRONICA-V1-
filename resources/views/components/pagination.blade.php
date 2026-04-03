@props([
    'paginator' => null,
])

@if($paginator)
    <div class="flex items-center justify-between px-4 py-3 border-t border-surface-100 bg-surface-50/50">
        
        <div class="flex items-center gap-4">
            <span class="text-xs text-surface-500">Resultados por página</span>
            <form method="GET" action="{{ url()->current() }}" class="inline">
                @foreach(request()->except(['per_page', 'page']) as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <select name="per_page" 
                        onchange="this.form.submit()"
                        class="rounded border border-surface-200 text-xs px-2 py-1.5 bg-white cursor-pointer hover:border-surface-300 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                    <option value="10" {{ $paginator->perPage() == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ $paginator->perPage() == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ $paginator->perPage() == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ $paginator->perPage() == 100 ? 'selected' : '' }}>100</option>
                </select>
            </form>
        </div>

        <div class="text-xs text-surface-500">
            Mostrando <span class="font-medium text-surface-700">{{ $paginator->firstItem() ?? 0 }}</span>
            -
            <span class="font-medium text-surface-700">{{ $paginator->lastItem() ?? 0 }}</span>
            de
            <span class="font-medium text-surface-700">{{ $paginator->total() }}</span>
        </div>

        <div class="flex items-center gap-1">
            @if($paginator->onFirstPage())
                <span class="p-1.5 rounded text-surface-300 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="p-1.5 rounded text-surface-500 hover:bg-surface-100 hover:text-surface-700 transition-colors"
                   title="Anterior">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            @endif

            @php
                $current = $paginator->currentPage();
                $last = $paginator->lastPage();
                $start = max(1, $current - 2);
                $end = min($last, $current + 2);
            @endphp

            @if($start > 1)
                <a href="{{ $paginator->url(1) }}"
                   class="px-2 py-1 rounded text-xs text-surface-500 hover:bg-surface-100">
                    1
                </a>
                @if($start > 2)
                    <span class="px-1 text-surface-400 text-xs">...</span>
                @endif
            @endif

            @for($i = $start; $i <= $end; $i++)
                @if($i === $current)
                    <span class="px-2 py-1 rounded text-xs bg-primary-500 text-white font-medium">{{ $i }}</span>
                @else
                    <a href="{{ $paginator->url($i) }}"
                       class="px-2 py-1 rounded text-xs text-surface-500 hover:bg-surface-100">
                        {{ $i }}
                    </a>
                @endif
            @endfor

            @if($end < $last)
                @if($end < $last - 1)
                    <span class="px-1 text-surface-400 text-xs">...</span>
                @endif
                <a href="{{ $paginator->url($last) }}"
                   class="px-2 py-1 rounded text-xs text-surface-500 hover:bg-surface-100">
                    {{ $last }}
                </a>
            @endif

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="p-1.5 rounded text-surface-500 hover:bg-surface-100 hover:text-surface-700 transition-colors"
                   title="Siguiente">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @else
                <span class="p-1.5 rounded text-surface-300 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            @endif
        </div>
    </div>
@endif
