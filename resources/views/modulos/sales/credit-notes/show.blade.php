@extends('layouts.app')

@section('title', 'Ver Nota de Crédito')

@section('page-header')
    <x-page-header title="Nota de Crédito" description="NC01-000012">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.credit-notes.edit', 1) }}">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                Editar
            </x-btn>
            <x-btn variant="outline" size="sm" href="{{ route('sales.credit-notes.index') }}">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Volver
            </x-btn>
            <x-btn variant="primary" size="sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Enviar por Email
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$creditNote = (object)[
    'id' => 1,
    'numero' => 'NC01-000012',
    'document_type' => 'factura',
    'serie' => 'F001',
    'reference_number' => '000120',
    'date' => '2026-03-09',
    'client' => (object)['nombre' => 'Tech Solutions S.A.', 'documento' => '10456789234', 'tipo' => 'DNI', 'direccion' => 'Av. Lima 123, Lima'],
    'credit_note_type' => '06',
    'credit_note_type_desc' => 'Devolución de Ítem(es)',
    'currency' => 'PEN',
    'motive' => 'Devolución de producto por defecto de calidad',
    'notes' => 'Cliente solicitó devolución total del producto',
    'status' => 'accepted',
    'sunat_code' => '0',
    'sunat_description' => 'La Nota de Crédito se aceptó',
    'items' => [
        (object)['codigo' => 'PROD-001', 'descripcion' => 'Laptop Dell Inspiron 15', 'unidad' => 'UND', 'cantidad' => 1, 'precio' => 2500.00, 'descuento' => 0, 'impuesto' => 'IGV 18%', 'total' => 2950.00],
    ],
    'subtotal' => 2500.00,
    'igv' => 450.00,
    'total' => 2950.00,
    'refund' => (object)['date' => '2026-03-09', 'account' => 'BCP', 'amount' => 850.00, 'observations' => 'Devolución a cuenta BCP'],
    'created_at' => '2026-03-09 14:30:00',
    'user' => 'Admin',
];
@endphp

@section('content')
<div class="space-y-4">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-surface-800">Datos del Documento</h3>
                        <p class="text-sm text-surface-500">Nota de Crédito Electrónica</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-badge text="Aceptada" color="success" />
                        <span class="text-sm text-surface-500">#{{ $creditNote->numero }}</span>
                    </div>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <p class="text-surface-500">Fecha de emisión</p>
                            <p class="font-medium text-surface-800">{{ \Carbon\Carbon::parse($creditNote->date)->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-surface-500">Documento referencia</p>
                            <p class="font-medium text-surface-800">{{ $creditNote->serie }}-{{ $creditNote->reference_number }}</p>
                        </div>
                        <div>
                            <p class="text-surface-500">Tipo de documento</p>
                            <p class="font-medium text-surface-800">{{ ucfirst($creditNote->document_type) }}</p>
                        </div>
                        <div>
                            <p class="text-surface-500">Moneda</p>
                            <p class="font-medium text-surface-800">{{ $creditNote->currency === 'PEN' ? 'Soles (S/)' : 'Dólares (USD)' }}</p>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Cliente</h3>
                </div>
                <div class="p-4">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center text-primary-600 font-bold text-lg">
                            {{ substr($creditNote->client->nombre, 0, 2) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-surface-800">{{ $creditNote->client->nombre }}</p>
                            <p class="text-sm text-surface-500">{{ $creditNote->client->tipo }}: {{ $creditNote->client->documento }}</p>
                            <p class="text-sm text-surface-500">{{ $creditNote->client->direccion }}</p>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Detalle de Ítems</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-50 text-surface-600">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium">#</th>
                                <th class="px-4 py-2 text-left font-medium">Código</th>
                                <th class="px-4 py-2 text-left font-medium">Descripción</th>
                                <th class="px-4 py-2 text-center font-medium">Und.</th>
                                <th class="px-4 py-2 text-right font-medium">Cant.</th>
                                <th class="px-4 py-2 text-right font-medium">Precio</th>
                                <th class="px-4 py-2 text-center font-medium">Dto %</th>
                                <th class="px-4 py-2 text-left font-medium">Impuesto</th>
                                <th class="px-4 py-2 text-right font-medium">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($creditNote->items as $index => $item)
                            <tr class="border-t border-surface-100">
                                <td class="px-4 py-2 text-surface-500">{{ $index + 1 }}</td>
                                <td class="px-4 py-2 text-surface-600">{{ $item->codigo }}</td>
                                <td class="px-4 py-2 text-surface-800">{{ $item->descripcion }}</td>
                                <td class="px-4 py-2 text-center text-surface-600">{{ $item->unidad }}</td>
                                <td class="px-4 py-2 text-right text-surface-600">{{ $item->cantidad }}</td>
                                <td class="px-4 py-2 text-right text-surface-600">S/ {{ number_format($item->precio, 2) }}</td>
                                <td class="px-4 py-2 text-center text-surface-600">{{ $item->descuento }}%</td>
                                <td class="px-4 py-2 text-surface-600">{{ $item->impuesto }}</td>
                                <td class="px-4 py-2 text-right font-medium text-surface-800">S/ {{ number_format($item->total, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>

            @if($creditNote->refund)
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Devolución de Dinero</h3>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="text-surface-500">Fecha</p>
                            <p class="font-medium text-surface-800">{{ \Carbon\Carbon::parse($creditNote->refund->date)->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-surface-500">Cuenta / Caja</p>
                            <p class="font-medium text-surface-800">{{ $creditNote->refund->account }}</p>
                        </div>
                        <div>
                            <p class="text-surface-500">Monto</p>
                            <p class="font-medium text-danger-600">S/ {{ number_format($creditNote->refund->amount, 2) }}</p>
                        </div>
                    </div>
                    @if($creditNote->refund->observations)
                    <div class="mt-3 pt-3 border-t border-surface-100">
                        <p class="text-surface-500 text-sm">Observaciones</p>
                        <p class="text-surface-700">{{ $creditNote->refund->observations }}</p>
                    </div>
                    @endif
                </div>
            </x-card>
            @endif

            @if($creditNote->motive || $creditNote->notes)
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Observaciones</h3>
                </div>
                <div class="p-4 space-y-3 text-sm">
                    @if($creditNote->motive)
                    <div>
                        <p class="text-surface-500">Motivo</p>
                        <p class="text-surface-700">{{ $creditNote->motive }}</p>
                    </div>
                    @endif
                    @if($creditNote->notes)
                    <div>
                        <p class="text-surface-500">Notas</p>
                        <p class="text-surface-700">{{ $creditNote->notes }}</p>
                    </div>
                    @endif
                </div>
            </x-card>
            @endif
        </div>

        <div class="space-y-4">
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Resumen</h3>
                </div>
                <div class="p-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">Subtotal</span>
                        <span class="text-surface-700 font-medium">S/ {{ number_format($creditNote->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">IGV (18%)</span>
                        <span class="text-surface-700 font-medium">S/ {{ number_format($creditNote->igv, 2) }}</span>
                    </div>
                    <div class="border-t border-surface-200 pt-3 flex justify-between">
                        <span class="font-semibold text-surface-800">Total</span>
                        <span class="text-xl font-bold text-danger-600">-S/ {{ number_format($creditNote->total, 2) }}</span>
                    </div>
                    @if($creditNote->refund)
                    <div class="pt-3 border-t border-surface-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-surface-500">Devolución</span>
                            <span class="text-danger-600 font-medium">-S/ {{ number_format($creditNote->refund->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm mt-1">
                            <span class="font-medium text-surface-700">Neto a favor</span>
                            <span class="font-bold text-green-600">S/ {{ number_format($creditNote->total - $creditNote->refund->amount, 2) }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Estado SUNAT</h3>
                </div>
                <div class="p-4 space-y-3">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        <span class="text-sm font-medium text-green-600">{{ $creditNote->sunat_description }}</span>
                    </div>
                    <div class="text-sm text-surface-500">
                        <p>Código: {{ $creditNote->sunat_code }}</p>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Información</h3>
                </div>
                <div class="p-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-surface-500">Creado por</span>
                        <span class="text-surface-700">{{ $creditNote->user }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-surface-500">Fecha de creación</span>
                        <span class="text-surface-700">{{ \Carbon\Carbon::parse($creditNote->created_at)->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-surface-500">Tipo de nota</span>
                        <span class="text-surface-700">{{ $creditNote->credit_note_type_desc }}</span>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Acciones</h3>
                </div>
                <div class="p-4 space-y-2">
                    <x-btn variant="primary" size="sm" class="w-full">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Descargar PDF
                    </x-btn>
                    <x-btn variant="outline" size="sm" class="w-full">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" /></svg>
                        Enviar por Email
                    </x-btn>
                    <x-btn variant="outline" size="sm" class="w-full text-danger-600 hover:bg-red-50">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Anular
                    </x-btn>
                </div>
            </x-card>
        </div>
    </div>
</div>
@endsection
