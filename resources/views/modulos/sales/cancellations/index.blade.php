@extends('layouts.app')
@section('title', 'Comunicaciones de Baja')
@section('page-header')
    <x-page-header title="Comunicaciones de Baja" description="Gestiona la anulación de comprobantes ante SUNAT">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-baja')">Nueva Comunicación</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$search = $search ?? '';
$status = $status ?? '';
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
@endphp

@section('content')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Bajas" :value="$counts['total']" icon="megaphone" color="primary" />
        <x-widget title="Aceptadas" :value="$counts['accepted']" icon="check-circle" color="success" />
        <x-widget title="Procesando" :value="$counts['processing']" icon="clock" color="warning" />
        <x-widget title="Rechazadas" :value="$counts['rejected']" icon="x-circle" color="danger" />
    </div>

    <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl flex gap-3">
        <x-icon name="exclamation-triangle" class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" />
        <div>
            <p class="text-sm font-semibold text-amber-800">¿Qué es una Comunicación de Baja?</p>
            <p class="text-xs text-amber-700 mt-1">Se utiliza para anular comprobantes de pago (facturas, boletas) que no fueron utilizados o que contienen errores, comunicándolo a SUNAT dentro de los 7 días calendario de la fecha de emisión.</p>
        </div>
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por número o motivo..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm">
                </div>
                <select name="status" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Todos los estados</option>
                    <option value="accepted" {{ $status === 'accepted' ? 'selected' : '' }}>Aceptada</option>
                    <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Procesando</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rechazada</option>
                </select>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                @if($search || $status || $dateFrom || $dateTo)
                    <a href="{{ route('sales.cancellations.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm">Limpiar</a>
                @endif
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'N° Comunicación'],
            ['label' => 'Tipo'],
            ['label' => 'Serie'],
            ['label' => 'Correlativo(s)'],
            ['label' => 'Fecha Baja'],
            ['label' => 'Motivo'],
            ['label' => 'Estado'],
            ['label' => 'Acciones', 'class' => 'w-20'],
        ]">
            @forelse($cancellations as $baja)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5 font-semibold text-primary-600 text-sm">{{ $baja->number }}</td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm">{{ $baja->document_type_label }}</td>
                    <td class="px-4 py-3.5 text-surface-700 font-medium text-sm">{{ $baja->series }}</td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm">
                        @if($baja->correlative_from === $baja->correlative_to)
                            {{ $baja->correlative_from }}
                        @else
                            {{ $baja->correlative_from }} — {{ $baja->correlative_to }}
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $baja->cancellation_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm max-w-xs truncate">{{ $baja->reason }}</td>
                    <td class="px-4 py-3.5"><x-badge :text="ucfirst($baja->status)" :color="$baja->status_color" /></td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-end gap-1 transition-opacity">
                            <form action="{{ route('sales.cancellations.destroy', $baja) }}" method="POST" onsubmit="return confirm('¿Eliminar esta comunicación?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500" title="Eliminar">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-surface-400">No hay comunicaciones de baja registradas.</td>
                </tr>
            @endforelse
        </x-table>

        @if($cancellations instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <x-pagination :paginator="$cancellations" />
        @endif
    </x-card>

    <x-modal id="baja" title="Nueva Comunicación de Baja" size="lg">
        <form action="{{ route('sales.cancellations.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg flex gap-2">
                    <x-icon name="exclamation-triangle" class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                    <p class="text-xs text-amber-700">Solo puedes anular comprobantes dentro de los 7 días calendario desde su emisión.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Tipo de Comprobante</label>
                        <select name="document_type" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                            <option value="">Seleccionar</option>
                            <option value="01">Factura</option>
                            <option value="03">Boleta de Venta</option>
                            <option value="07">Nota de Crédito</option>
                            <option value="08">Nota de Débito</option>
                        </select>
                    </div>
                    <x-input name="series" label="Serie" placeholder="Ej: F001" required />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input name="correlative_from" label="Correlativo Desde" placeholder="Ej: 000100" required />
                    <x-input name="correlative_to" label="Correlativo Hasta" placeholder="Ej: 000102" required />
                </div>
                <x-input name="cancellation_date" label="Fecha de Baja" type="date" :value="date('Y-m-d')" required />
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Motivo de Baja <span class="text-danger-500">*</span></label>
                    <textarea name="reason" rows="3" placeholder="Descripción del motivo de la baja..." required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none resize-none"></textarea>
                </div>
            </div>
            <x-slot:footer>
                <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-baja')">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" type="submit">Enviar a SUNAT</x-btn>
            </x-slot:footer>
        </form>
    </x-modal>
@endsection

