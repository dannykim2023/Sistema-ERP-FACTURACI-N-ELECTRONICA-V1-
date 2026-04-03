@extends('layouts.app')

@section('title', 'Comprobantes')

@section('page-header')
    <x-page-header title="Comprobantes de Venta" description="Gestiona facturas y boletas electrónicas">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.invoices.create') }}">Nuevo Comprobante</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
function getInvoiceStatusColor($status) {
    return [
        'pagada' => 'success',
        'parcial' => 'warning',
        'pendiente' => 'warning',
        'vencida' => 'danger',
        'anulada' => 'danger',
    ][$status] ?? 'default';
}

$counts = [
    'total' => \App\Models\Invoice::count(),
    'pagados' => \App\Models\Invoice::where('status', 'pagada')->count(),
    'pendientes' => \App\Models\Invoice::where('status', 'pendiente')->count(),
    'anulados' => \App\Models\Invoice::where('status', 'anulada')->count(),
];
@endphp

@section('content')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Emitidos" :value="$counts['total']" icon="document-text" color="primary" />
        <x-widget title="Pagados" :value="$counts['pagados']" icon="banknotes" color="success" />
        <x-widget title="Pendientes" :value="$counts['pendientes']" icon="clock" color="warning" />
        <x-widget title="Anulados" :value="$counts['anulados']" icon="x-circle" color="danger" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-end gap-3">
                <div class="relative flex-1 min-w-[200px] max-w-sm">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" placeholder="N° comprobante o cliente..." value="{{ $search ?? '' }}"
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <select name="type" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Tipo: Todos</option>
                    <option value="factura" {{ ($type ?? '') == 'factura' ? 'selected' : '' }}>Factura</option>
                    <option value="boleta" {{ ($type ?? '') == 'boleta' ? 'selected' : '' }}>Boleta</option>
                </select>
                <select name="status" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Estado: Todos</option>
                    <option value="emitida" {{ ($status ?? '') == 'emitida' ? 'selected' : '' }}>Emitida</option>
                    <option value="pagada" {{ ($status ?? '') == 'pagada' ? 'selected' : '' }}>Pagada</option>
                    <option value="pendiente" {{ ($status ?? '') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="anulada" {{ ($status ?? '') == 'anulada' ? 'selected' : '' }}>Anulada</option>
                </select>
                <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5">
                <input type="date" name="date_to" value="{{ $dateTo ?? '' }}" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5">
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                <a href="{{ route('sales.invoices.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm text-surface-600 hover:bg-surface-50">Limpiar</a>
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'Comprobante'],
            ['label' => 'Tipo'],
            ['label' => 'Cliente'],
            ['label' => 'Fecha'],
            ['label' => 'Estado'],
            ['label' => 'SUNAT'],
            ['label' => 'Total', 'class' => 'text-right'],
            ['label' => 'Acciones', 'class' => 'w-48'],
        ]">
            @foreach($invoices as $inv)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5">
                        <a href="{{ route('sales.invoices.show', $inv) }}" class="font-bold text-primary-600 hover:text-primary-700 transition-colors">
                            {{ $inv->series }}-{{ $inv->number }}
                        </a>
                    </td>
                    <td class="px-4 py-3.5"><x-badge :text="ucfirst($inv->type)" :color="$inv->type === 'factura' ? 'primary' : 'default'" /></td>
                    <td class="px-4 py-3.5">
                        <div class="flex flex-col">
                            <span class="text-surface-700 font-medium text-sm">{{ $inv->contact->name }}</span>
                            <span class="text-xs text-surface-400 font-mono">{{ $inv->contact->document_number }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $inv->issue_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5"><x-badge :text="ucfirst($inv->status)" :color="getInvoiceStatusColor($inv->status)" /></td>
                    <td class="px-4 py-3.5">
                        <x-badge text="Aceptada" color="success" size="sm" />
                    </td>
                    <td class="px-4 py-3.5 text-right font-black text-surface-900">S/ {{ number_format($inv->total_amount, 2) }}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-1"
                            x-data="{ 
                                deleteItem() {
                                    $dispatch('open-modal-delete-confirm');
                                    window.addEventListener('confirm-delete', () => {
                                        fetch('{{ route('sales.invoices.destroy', $inv) }}', {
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
                            <a href="{{ route('sales.invoices.show', $inv) }}" title="Ver Detalles" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500 transition-colors">
                                <x-icon name="eye" class="w-4 h-4" />
                            </a>
                            <a href="{{ route('sales.invoices.edit', $inv) }}" title="Editar" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </a>
                            <button title="Enviar" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-green-500 transition-colors">
                                <x-icon name="paper-airplane" class="w-4 h-4" />
                            </button>
                            <button @click="deleteItem()" title="Eliminar" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500 transition-colors">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :paginator="$invoices" />
    </x-card>
@endsection
