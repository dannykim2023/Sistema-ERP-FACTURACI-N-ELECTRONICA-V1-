@extends('layouts.app')
@section('title', 'Ver Guía de Remisión')
@section('page-header')
    <x-page-header title="Guía de Remisión" description="{{ $dispatchGuide->series }}-{{ str_pad($dispatchGuide->number, 8, '0', STR_PAD_LEFT) }}">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('sales.dispatch-guides.index') }}">
                Volver
            </x-btn>
            <x-btn variant="primary" size="sm" icon="printer" onclick="window.print()">
                Imprimir
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-bold text-surface-800">Datos del Traslado</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm">
                        <div>
                            <p class="text-xs font-bold text-surface-400 uppercase mb-1">Fecha Emisión</p>
                            <p class="font-bold text-surface-800">{{ $dispatchGuide->issue_date->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-surface-400 uppercase mb-1">Inicio de Traslado</p>
                            <p class="font-bold text-primary-600">{{ $dispatchGuide->transfer_start_date->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-surface-400 uppercase mb-1">Motivo</p>
                            <p class="font-bold text-surface-800">
                                @php
                                    $reasons = [
                                        '01' => 'Venta', '02' => 'Compra', '04' => 'Traslado', '08' => 'Importación', '09' => 'Exportación', '13' => 'Otros'
                                    ];
                                @endphp
                                {{ $reasons[$dispatchGuide->reason_code] ?? $dispatchGuide->reason_code }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-surface-400 uppercase mb-1">Estado</p>
                            <x-badge :text="ucfirst($dispatchGuide->status)" variant="success" />
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-bold text-surface-800">Puntos de Partida y Llegada</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs font-bold text-surface-400 uppercase mb-1">Origen</p>
                        <p class="text-sm text-surface-800">{{ $dispatchGuide->origin_address }}</p>
                        @if($dispatchGuide->origin_ubigeo)
                            <p class="text-xs text-surface-500">Ubigeo: {{ $dispatchGuide->origin_ubigeo }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-bold text-surface-400 uppercase mb-1">Destino</p>
                        <p class="text-sm text-surface-800">{{ $dispatchGuide->destination_address }}</p>
                         @if($dispatchGuide->destination_ubigeo)
                            <p class="text-xs text-surface-500">Ubigeo: {{ $dispatchGuide->destination_ubigeo }}</p>
                        @endif
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-bold text-surface-800">Bienes Transportados</h3>
                </div>
                <div class="overflow-hidden">
                    <x-table :headers="[
                        ['label' => 'Item'],
                        ['label' => 'U.M'],
                        ['label' => 'Cant.', 'class' => 'text-right'],
                    ]">
                        @foreach($dispatchGuide->items as $item)
                            <tr>
                                <td class="px-4 py-4">
                                    <p class="font-bold text-surface-800 text-sm">{{ $item->name }}</p>
                                    @if($item->description)
                                        <p class="text-xs text-surface-500 mt-0.5">{{ $item->description }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-sm font-medium text-surface-600">{{ $item->unit_of_measure }}</td>
                                <td class="px-4 py-4 text-right font-black text-surface-800 text-sm">{{ number_format($item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </x-table>
                </div>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card :padding="false">
                <div class="p-6 flex items-center gap-4 border-b border-surface-100">
                    <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center text-primary-600 font-black text-xl shadow-inner">
                        {{ substr($dispatchGuide->contact->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="text-xs font-bold text-surface-400 uppercase tracking-widest leading-none mb-1">Destinatario</p>
                        <h4 class="text-base font-extrabold text-surface-800 leading-tight">{{ $dispatchGuide->contact->name }}</h4>
                        <p class="text-sm text-surface-500">{{ $dispatchGuide->contact->document_type }}: {{ $dispatchGuide->contact->document_number }}</p>
                    </div>
                </div>
                @if($dispatchGuide->invoice)
                <div class="p-4 bg-surface-50">
                    <p class="text-xs font-bold text-surface-500 mb-1">Documento Asociado</p>
                    <a href="{{ route('sales.invoices.show', $dispatchGuide->invoice) }}" class="text-sm font-bold text-primary-600 hover:underline">
                        Factura {{ $dispatchGuide->invoice->series }}-{{ str_pad($dispatchGuide->invoice->number, 8, '0', STR_PAD_LEFT) }}
                    </a>
                </div>
                @endif
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-bold text-surface-800">Transporte</h3>
                </div>
                <div class="p-4 space-y-4">
                    <div>
                        <p class="text-xs font-bold text-surface-400 uppercase text-sm mb-1">Modalidad</p>
                        <p class="text-sm font-medium text-surface-800">
                            {{ $dispatchGuide->transport_mode == '01' ? 'Transporte Público' : 'Transporte Privado' }}
                        </p>
                    </div>

                    @if($dispatchGuide->transport_mode == '01')
                    <div>
                        <p class="text-xs font-bold text-surface-400 uppercase text-sm mb-1">Transportista</p>
                        <p class="text-sm font-medium text-surface-800">{{ $dispatchGuide->carrier_name }}</p>
                        <p class="text-xs text-surface-500">RUC: {{ $dispatchGuide->carrier_document_number }}</p>
                        <p class="text-xs text-surface-500">Placa: {{ $dispatchGuide->vehicle_plate }}</p>
                    </div>
                    @else
                    <div>
                        <p class="text-xs font-bold text-surface-400 uppercase text-sm mb-1">Conductor</p>
                        <p class="text-sm font-medium text-surface-800">{{ $dispatchGuide->driver_name }}</p>
                        <p class="text-xs text-surface-500">Licencia: {{ $dispatchGuide->driver_license }}</p>
                        <p class="text-xs text-surface-500">DNI: {{ $dispatchGuide->driver_document_number }}</p>
                    </div>
                    @endif
                </div>
            </x-card>
        </div>
    </div>
</div>
@endsection
