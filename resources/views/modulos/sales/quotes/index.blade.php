@extends('layouts.app')
@section('title', 'Cotizaciones')
@section('page-header')
    <x-page-header title="Cotizaciones" description="Gestiona las cotizaciones enviadas a tus clientes">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.quotations.create') }}">Nueva Cotización</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
function getQuoteStatusColor($status) {
    return [
        'pendiente' => 'warning',
        'enviada' => 'info',
        'aceptada' => 'success',
        'rechazada' => 'danger',
        'vencida' => 'default',
    ][$status] ?? 'default';
}

$counts = [
    'total' => \App\Models\Quotation::count(),
    'aceptadas' => \App\Models\Quotation::where('status', 'aceptada')->count(),
    'pendientes' => \App\Models\Quotation::where('status', 'pendiente')->count(),
    'otros' => \App\Models\Quotation::whereIn('status', ['rechazada', 'vencida'])->count(),
];
@endphp

@section('content')
    {{-- Widgets --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Cotizaciones" value="{{ $counts['total'] }}" icon="document-duplicate" color="primary" />
        <x-widget title="Aceptadas" value="{{ $counts['aceptadas'] }}" icon="check-circle" color="success" />
        <x-widget title="Pendientes" value="{{ $counts['pendientes'] }}" icon="clock" color="warning" />
        <x-widget title="Rechazadas/Vencidas" value="{{ $counts['otros'] }}" icon="x-circle" color="danger" />
    </div>

    <x-card :padding="false">
        {{-- Filtros --}}
        <div class="p-4 border-b border-surface-100">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" placeholder="Buscar por número o cliente..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none bg-white">
                </div>
                <select class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Todos los estados</option>
                    <option>Borrador</option>
                    <option>Enviada</option>
                    <option>Aceptada</option>
                    <option>Rechazada</option>
                    <option>Vencida</option>
                </select>
                <input type="date" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white">
                <input type="date" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white">
            </div>
        </div>

        {{-- Tabla --}}
        <x-table :headers="[
            ['label' => '#'],
            ['label' => 'Número'],
            ['label' => 'Cliente'],
            ['label' => 'Emisión'],
            ['label' => 'Vencimiento'],
            ['label' => 'Total', 'class' => 'text-right'],
            ['label' => 'Estado'],
            ['label' => '', 'class' => 'w-36'],
        ]">
            @foreach ($quotations as $i => $quote)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5 text-xs text-surface-400">{{ $quotations->firstItem() + $i }}</td>
                    <td class="px-4 py-3.5 font-semibold text-primary-600 text-sm">{{ $quote->number }}</td>
                    <td class="px-4 py-3.5 text-surface-700 text-sm">{{ $quote->contact->name }}</td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $quote->date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $quote->valid_until->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5 text-right font-bold text-surface-800">S/ {{ number_format($quote->total, 2) }}</td>
                    <td class="px-4 py-3.5"><x-badge :text="ucfirst($quote->status)" :color="getQuoteStatusColor($quote->status)" /></td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity"
                            x-data="{ 
                                deleteItem() {
                                    $dispatch('open-modal-delete-confirm');
                                    window.addEventListener('confirm-delete', () => {
                                        fetch('{{ route('sales.quotations.destroy', $quote) }}', {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Content-Type': 'application/json',
                                                'Accept': 'application/json'
                                            },
                                            body: JSON.stringify({ _method: 'DELETE' })
                                        }).then(res => {
                                            if(res.ok) window.location.reload();
                                        });
                                    }, { once: true });
                                }
                            }">
                            <a href="{{ route('sales.quotations.show', $quote) }}" title="Ver" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500 transition-colors">
                                <x-icon name="eye" class="w-4 h-4" />
                            </a>
                            <a href="{{ route('sales.quotations.edit', $quote) }}" title="Editar" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </a>
                            <button title="Convertir a Factura" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-green-500 transition-colors"
                                onclick="window.location.href='{{ route('sales.quotations.convert', $quote) }}'">
                                <x-icon name="document-check" class="w-4 h-4" />
                            </button>
                            <button @click="deleteItem()" title="Eliminar" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500 transition-colors">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :total="$quotations->total()" :from="$quotations->firstItem()" :to="$quotations->lastItem()" :currentPage="$quotations->currentPage()" :lastPage="$quotations->lastPage()" />
    </x-card>
@endsection
