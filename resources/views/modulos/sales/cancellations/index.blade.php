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
$bajas = [
    ['no' => 'RA-00001', 'tipo_comprobante' => 'Factura', 'serie' => 'F001', 'correlativo_desde' => '000100', 'correlativo_hasta' => '000102', 'fecha' => '12/03/2026', 'motivo' => 'Error en los datos del cliente', 'status' => 'Aceptada', 'color' => 'success'],
    ['no' => 'RA-00002', 'tipo_comprobante' => 'Boleta', 'serie' => 'B001', 'correlativo_desde' => '000088', 'correlativo_hasta' => '000088', 'fecha' => '10/03/2026', 'motivo' => 'Comprobante emitido por error', 'status' => 'Procesando', 'color' => 'warning'],
    ['no' => 'RA-00003', 'tipo_comprobante' => 'Factura', 'serie' => 'F001', 'correlativo_desde' => '000075', 'correlativo_hasta' => '000076', 'fecha' => '05/03/2026', 'motivo' => 'Anulación solicitada por el cliente', 'status' => 'Rechazada', 'color' => 'danger'],
];
@endphp

@section('content')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Bajas" value="8" icon="megaphone" color="primary" />
        <x-widget title="Aceptadas" value="5" icon="check-circle" color="success" />
        <x-widget title="Procesando" value="2" icon="clock" color="warning" />
        <x-widget title="Rechazadas" value="1" icon="x-circle" color="danger" />
    </div>

    {{-- Info box --}}
    <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl flex gap-3">
        <x-icon name="exclamation-triangle" class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" />
        <div>
            <p class="text-sm font-semibold text-amber-800">¿Qué es una Comunicación de Baja?</p>
            <p class="text-xs text-amber-700 mt-1">Se utiliza para anular comprobantes de pago (facturas, boletas) que no fueron utilizados o que contienen errores, comunicándolo a SUNAT dentro de los 7 días calendario de la fecha de emisión.</p>
        </div>
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Buscar por número o motivo..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <select class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Todos los estados</option>
                    <option>Aceptada</option>
                    <option>Procesando</option>
                    <option>Rechazada</option>
                </select>
                <input type="date" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
            </div>
        </div>

        <x-table :headers="[
            ['label' => 'N° Comunicación'],
            ['label' => 'Tipo'],
            ['label' => 'Serie'],
            ['label' => 'Correlativo(s)'],
            ['label' => 'Fecha Baja'],
            ['label' => 'Motivo'],
            ['label' => 'Estado'],
            ['label' => '', 'class' => 'w-20'],
        ]">
            @foreach($bajas as $baja)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5 font-semibold text-primary-600 text-sm">{{ $baja['no'] }}</td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm">{{ $baja['tipo_comprobante'] }}</td>
                    <td class="px-4 py-3.5 text-surface-700 font-medium text-sm">{{ $baja['serie'] }}</td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm">
                        @if($baja['correlativo_desde'] === $baja['correlativo_hasta'])
                            {{ $baja['correlativo_desde'] }}
                        @else
                            {{ $baja['correlativo_desde'] }} — {{ $baja['correlativo_hasta'] }}
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $baja['fecha'] }}</td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm max-w-xs truncate">{{ $baja['motivo'] }}</td>
                    <td class="px-4 py-3.5"><x-badge :text="$baja['status']" :color="$baja['color']" /></td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500" title="Ver detalle">
                                <x-icon name="eye" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :total="8" :from="1" :to="3" :currentPage="1" :lastPage="3" />
    </x-card>

    {{-- Modal Nueva Baja --}}
    <x-modal id="baja" title="Nueva Comunicación de Baja" size="lg">
        <div class="space-y-5">
            <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg flex gap-2">
                <x-icon name="exclamation-triangle" class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                <p class="text-xs text-amber-700">Solo puedes anular comprobantes dentro de los 7 días calendario desde su emisión.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-select name="tipo_comprobante" label="Tipo de Comprobante">
                    <option value="">Seleccionar</option>
                    <option value="01">Factura</option>
                    <option value="03">Boleta de Venta</option>
                    <option value="07">Nota de Crédito</option>
                    <option value="08">Nota de Débito</option>
                </x-select>
                <x-input name="serie" label="Serie" placeholder="Ej: F001" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input name="correlativo_desde" label="Correlativo Desde" placeholder="Ej: 000100" />
                <x-input name="correlativo_hasta" label="Correlativo Hasta" placeholder="Ej: 000102" />
            </div>
            <x-input name="fecha_baja" label="Fecha de Baja" type="date" />
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Motivo de Baja <span class="text-danger-500">*</span></label>
                <textarea name="motivo" rows="3" placeholder="Descripción del motivo de la baja..."
                    class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none resize-none"></textarea>
            </div>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-baja')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" @click="$dispatch('close-modal-baja'); alert('Comunicación de baja registrada (demo)')">Enviar a SUNAT</x-btn>
        </x-slot:footer>
    </x-modal>
@endsection
