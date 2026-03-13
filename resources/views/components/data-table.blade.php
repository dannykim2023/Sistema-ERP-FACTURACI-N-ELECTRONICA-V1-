@props([
    'title' => '',
    'description' => '',
    'columns' => [],
    'data' => [],
    'searchPlaceholder' => 'Buscar...',
    'searchUrl' => '',
    'filters' => [],
    'pagination' => true,
    'checkbox' => false,
    'actions' => true,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-surface-200/60 overflow-hidden']) }}>
    @if($title || $filters || $searchUrl)
    <div class="p-4 border-b border-surface-100">
        @if($title)
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
            <div>
                <h3 class="text-lg font-semibold text-surface-800">{{ $title }}</h3>
                @if($description)
                <p class="text-sm text-surface-500 mt-0.5">{{ $description }}</p>
                @endif
            </div>
            @if(isset($actionsSlot) || isset($actions))
            <div class="flex items-center gap-2">
                {{ $actions ?? $actionsSlot ?? '' }}
            </div>
            @endif
        </div>
        @endif

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            @if($searchUrl)
            <div class="relative flex-1 max-w-md">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" 
                    placeholder="{{ $searchPlaceholder }}"
                    class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-all"
                    x-data="{ q: '' }"
                    @input.debounce.300ms="window.location.search = '?q=' + $event.target.value">
            </div>
            @endif

            @if(count($filters) > 0)
            <div class="flex flex-wrap items-center gap-2">
                @php $filterKey = $filter['key'] @endphp
                @foreach($filters as $filter)
                <select 
                    class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none cursor-pointer"
                    onchange="window.location.search = '?{{ $filterKey }}=' + this.value"
                    wire:ignore>
                    <option value="">{{ $filter['label'] }}</option>
                    @foreach($filter['options'] as $value => $text)
                    <option value="{{ $value }}">{{ $text }}</option>
                    @endforeach
                </select>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-surface-100 bg-surface-50/50">
                    @if($checkbox)
                    <th class="text-left px-4 py-3 w-10">
                        <input type="checkbox" class="rounded border-surface-300 text-primary-500 focus:ring-primary-500/20">
                    </th>
                    @endif
                    @foreach($columns as $col)
                    <th class="text-left px-4 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider {{ $col['class'] ?? '' }}">
                        {{ $col['label'] }}
                    </th>
                    @endforeach
                    @if($actions && (isset($actionsSlot) || isset($actions)))
                    <th class="text-right px-4 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider w-20">Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-50">
                @if(count($data) > 0)
                    @foreach($data as $row)
                    <tr class="hover:bg-surface-50/50 transition-colors group">
                        @if($checkbox)
                        <td class="px-4 py-3">
                            <input type="checkbox" class="rounded border-surface-300 text-primary-500 focus:ring-primary-500/20">
                        </td>
                        @endif
                        @foreach($columns as $col)
                        <td class="px-4 py-3 {{ $col['class'] ?? '' }}">
                            @if(isset($col['component']))
                                @component($col['component'], ['data' => $row, 'column' => $col])
                                @endcomponent
                            @elseif(isset($col['slot']))
                                {{ $col['slot']($row) }}
                            @else
                                {{ $row[$col['key']] ?? '' }}
                            @endif
                        </td>
                        @endforeach
                        @if($actions && (isset($actionsSlot) || isset($actions)))
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                {{ $actions ?? $actionsSlot ?? '' }}
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="{{ count($columns) + ($checkbox ? 1 : 0) + ($actions ? 1 : 0) }}" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-surface-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="text-surface-500 font-medium">No hay registros</p>
                                <p class="text-surface-400 text-xs mt-1">No se encontraron datos para mostrar</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    @if($pagination)
    <div class="flex items-center justify-between px-4 py-3 border-t border-surface-100">
        <p class="text-sm text-surface-400">
            Mostrando <span class="font-medium text-surface-600">1</span> a <span class="font-medium text-surface-600">{{ count($data) }}</span> de <span class="font-medium text-surface-600">{{ count($data) }}</span> registros
        </p>
        <div class="flex items-center gap-1">
            <button class="px-3 py-1.5 rounded-lg text-sm text-surface-400 cursor-not-allowed">Anterior</button>
            <button class="px-3 py-1.5 rounded-lg text-sm bg-primary-500 text-white font-medium cursor-pointer">1</button>
            <button class="px-3 py-1.5 rounded-lg text-sm text-surface-600 hover:bg-surface-100 transition-colors cursor-pointer">2</button>
            <button class="px-3 py-1.5 rounded-lg text-sm text-surface-600 hover:bg-surface-100 transition-colors cursor-pointer">Siguiente</button>
        </div>
    </div>
    @endif
</div>
