@extends('layouts.app')
@section('title', 'Pago ' . $supplierPayment->number)

@section('page-header')
    <x-page-header :title="'Pago ' . $supplierPayment->number" description="Detalle del pago a proveedor">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-uturn-left" href="{{ route('purchases.supplier-payments.index') }}">Volver</x-btn>
            <x-btn variant="outline" size="sm" icon="printer" href="#">Imprimir</x-btn>
            <x-btn variant="primary" size="sm" icon="pencil" :href="route('purchases.supplier-payments.edit', $supplierPayment)">Editar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$conceptTypes = [
    'factura' => 'Factura de Proveedor',
    'anticipo' => 'Anticipo a Proveedor',
    'gasto' => 'Gasto General',
    'personal' => 'Pago a Personal',
    'transporte' => 'Servicio de Transporte',
    'alquiler' => 'Alquiler',
    'servicios' => 'Servicios Públicos',
    'otros' => 'Otros',
];
@endphp

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <div class="flex justify-between items-start mb-6 pb-6 border-b border-surface-100">
                    <div class="flex gap-4">
                        <div class="w-14 h-14 bg-danger-100 rounded-xl flex items-center justify-center">
                            <x-icon name="banknotes" class="w-7 h-7 text-danger-600" />
                        </div>
                        <div>
                            <h2 class="font-bold text-surface-800 text-xl">{{ $supplierPayment->number }}</h2>
                            <p class="text-sm text-surface-500">Pago a Proveedor</p>
                            <x-badge text="Completado" color="success" class="mt-2" />
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-surface-400 uppercase tracking-wider mb-1">Monto Pagado</p>
                        <p class="text-3xl font-black text-danger-600">-S/ {{ number_format($supplierPayment->amount, 2) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                    <div class="col-span-2">
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Proveedor</p>
                        <p class="font-bold text-surface-800 text-base">{{ $supplierPayment->contact->name }}</p>
                        <p class="text-sm text-surface-500">{{ $supplierPayment->contact->document_type ?? 'DNI/RUC' }}: {{ $supplierPayment->contact->document_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Fecha de Pago</p>
                        <p class="font-bold text-surface-800 text-sm">{{ $supplierPayment->payment_date->format('d M, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Método</p>
                        <p class="font-bold text-surface-800 text-sm capitalize">{{ $supplierPayment->payment_method }}</p>
                    </div>
                </div>

                <div class="bg-surface-50 rounded-lg p-4 mb-6">
                    <h4 class="text-sm font-semibold text-surface-700 mb-3">Detalles del Pago</h4>
                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-surface-400">Tipo de Concepto</dt>
                            <dd class="font-medium text-surface-800">{{ $conceptTypes[$supplierPayment->concept_type] ?? $supplierPayment->concept_type }}</dd>
                        </div>
                        @if($supplierPayment->payable)
                        <div>
                            <dt class="text-surface-400">Documento Relacionado</dt>
                            <dd class="font-medium text-surface-800">{{ $supplierPayment->payable->number ?? '-' }}</dd>
                        </div>
                        @endif
                        @if($supplierPayment->transaction_number)
                        <div>
                            <dt class="text-surface-400">N° de Operación</dt>
                            <dd class="font-medium text-surface-800">{{ $supplierPayment->transaction_number }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-surface-400">Moneda</dt>
                            <dd class="font-medium text-surface-800">Soles (PEN)</dd>
                        </div>
                    </dl>
                </div>

                @if($supplierPayment->notes)
                <div class="mb-4">
                    <h4 class="text-sm font-semibold text-surface-700 mb-2">Notas / Observaciones</h4>
                    <p class="text-sm text-surface-600 bg-surface-50 rounded-lg p-3">{{ $supplierPayment->notes }}</p>
                </div>
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Acciones Rápidas">
                <div class="space-y-2">
                    <a href="{{ route('purchases.supplier-payments.edit', $supplierPayment) }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-surface-50 transition-colors">
                        <x-icon name="pencil" class="w-5 h-5 text-surface-400" />
                        <span class="text-sm text-surface-700">Editar Pago</span>
                    </a>
                    <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-surface-50 transition-colors">
                        <x-icon name="printer" class="w-5 h-5 text-surface-400" />
                        <span class="text-sm text-surface-700">Imprimir Comprobante</span>
                    </button>
                    <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-surface-50 transition-colors">
                        <x-icon name="document-arrow-down" class="w-5 h-5 text-surface-400" />
                        <span class="text-sm text-surface-700">Exportar PDF</span>
                    </button>
                </div>
            </x-card>

            <x-card title="Información">
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-surface-500">Número:</dt>
                        <dd class="font-medium text-surface-800">{{ $supplierPayment->number }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-surface-500">Creado:</dt>
                        <dd class="font-medium text-surface-800">{{ $supplierPayment->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-surface-500">Actualizado:</dt>
                        <dd class="font-medium text-surface-800">{{ $supplierPayment->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>
    </div>
@endsection
