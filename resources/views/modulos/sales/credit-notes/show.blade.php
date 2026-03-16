@extends('layouts.app')
@section('title', 'Ver Nota de Crédito')
@section('page-header')
    <x-page-header title="Nota de Crédito" description="{{ $creditNote->series }}-{{ str_pad($creditNote->number, 8, '0', STR_PAD_LEFT) }}">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('sales.credit-notes.index') }}">
                Volver
            </x-btn>
            <x-btn variant="primary" size="sm" icon="envelope">
                Enviar por Email
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Principal --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Datos Generales --}}
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-surface-800">Datos del Documento</h3>
                        <p class="text-xs text-surface-500 font-medium">Nota de Crédito Electrónica</p>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm">
                        <div>
                            <p class="text-xs font-bold text-surface-400 uppercase mb-1">Fecha Emisión</p>
                            <p class="font-bold text-surface-800">{{ $creditNote->issue_date->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-surface-400 uppercase mb-1">Doc. Referencia</p>
                            <p class="font-bold text-primary-600">
                                {{ $creditNote->invoice->series }}-{{ str_pad($creditNote->invoice->number, 8, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-surface-400 uppercase mb-1">Estado SUNAT</p>
                            <x-badge :text="ucfirst($creditNote->status)" variant="success" />
                        </div>
                        <div>
                            <p class="text-xs font-bold text-surface-400 uppercase mb-1">Moneda</p>
                            <p class="font-bold text-surface-800">Soles (PEN)</p>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-surface-100 italic text-sm text-surface-600">
                        <strong class="text-surface-800 not-italic">Motivo:</strong> 
                        @php
                            $reasons = ['01' => 'Anulación de la operación', '02' => 'Anulación por error en el RUC', '03' => 'Corrección por error en la descripción', '04' => 'Descuento global', '05' => 'Descuento por ítem', '06' => 'Devolución total', '07' => 'Devolución por ítem', '08' => 'Bonificación', '09' => 'Disminución en el valor', '10' => 'Otros Conceptos'];
                        @endphp
                        {{ $creditNote->reason_code }} - {{ $reasons[$creditNote->reason_code] ?? 'Otro' }}
                        @if($creditNote->reason_description)
                            <p class="mt-1">— {{ $creditNote->reason_description }}</p>
                        @endif
                    </div>
                </div>
            </x-card>

            {{-- Cliente --}}
            <x-card :padding="false">
                <div class="p-6 flex items-center gap-4">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center text-primary-600 font-black text-xl shadow-inner">
                        {{ substr($creditNote->invoice->contact->name, 0, 2) }}
                    </div>
                    <div class="flex-1">
                        <h4 class="text-lg font-extrabold text-surface-800">{{ $creditNote->invoice->contact->name }}</h4>
                        <div class="flex items-center gap-4 mt-1 text-sm text-surface-500 font-medium">
                            <span class="flex items-center gap-1"><x-icon name="identification" class="w-4 h-4" /> {{ $creditNote->invoice->contact->document_number }}</span>
                            @if($creditNote->invoice->contact->address)
                                <span class="flex items-center gap-1"><x-icon name="map-pin" class="w-4 h-4" /> {{ $creditNote->invoice->contact->address }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </x-card>

            {{-- items --}}
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-bold text-surface-800">Detalle de la Nota</h3>
                </div>
                <div class="overflow-hidden">
                    <x-table :headers="[
                        ['label' => 'Item'],
                        ['label' => 'Cant.'],
                        ['label' => 'P. Unitario', 'class' => 'text-right'],
                        ['label' => 'Impuesto'],
                        ['label' => 'Total', 'class' => 'text-right'],
                    ]">
                        @foreach($creditNote->items as $item)
                            <tr>
                                <td class="px-4 py-4">
                                    <p class="font-bold text-surface-800 text-sm">{{ $item->name }}</p>
                                    @if($item->description)
                                        <p class="text-xs text-surface-500 mt-0.5">{{ $item->description }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-sm font-medium text-surface-600">{{ number_format($item->quantity, 2) }}</td>
                                <td class="px-4 py-4 text-right text-sm font-medium text-surface-600">S/ {{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-4 py-4 text-sm font-medium text-surface-500 text-center">IGV (18%)</td>
                                <td class="px-4 py-4 text-right font-black text-surface-800 text-sm italic">S/ {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </x-table>
                </div>
            </x-card>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Resumen Económico --}}
            <x-card class="bg-surface-900 border-none shadow-xl relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-500/10 rounded-full blur-2xl"></div>
                <div class="p-6 relative">
                    <h3 class="text-xs font-black text-primary-400 uppercase tracking-widest mb-4">Resumen de Importes</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center group">
                            <span class="text-sm text-surface-400 font-bold group-hover:text-surface-300 transition-colors">Subtotal</span>
                            <span class="text-sm text-surface-200 font-black tracking-tight">S/ {{ number_format($creditNote->total_amount - $creditNote->total_igv, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-sm text-surface-400 font-bold group-hover:text-surface-300 transition-colors">IGV (18%)</span>
                            <span class="text-sm text-surface-200 font-black tracking-tight">S/ {{ number_format($creditNote->total_igv, 2) }}</span>
                        </div>
                        <div class="pt-4 border-t border-surface-700/50 flex justify-between items-baseline">
                            <span class="text-base font-black text-white italic">TOTAL</span>
                            <div class="text-right">
                                <span class="text-2xl font-black text-primary-400 tracking-tighter shadow-primary-500/10">-S/ {{ number_format($creditNote->total_amount, 2) }}</span>
                                <p class="text-[10px] text-surface-500 font-bold uppercase mt-1">Soles</p>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>

            {{-- Factura Original --}}
            <x-card :padding="false" class="border-l-4 border-primary-500">
                <div class="p-4 border-b border-surface-100 flex items-center justify-between">
                    <h3 class="font-bold text-surface-800 text-xs uppercase tracking-tighter">Documento Vinculado</h3>
                    <x-badge :text="strtoupper($creditNote->invoice->status)" variant="info" />
                </div>
                <div class="p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-surface-50 rounded-lg flex items-center justify-center">
                            <x-icon name="document-text" class="w-5 h-5 text-surface-400" />
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-surface-800 truncate">{{ $creditNote->invoice->series }}-{{ str_pad($creditNote->invoice->number, 8, '0', STR_PAD_LEFT) }}</p>
                            <a href="{{ route('sales.invoices.show', $creditNote->invoice) }}" class="text-xs text-primary-500 font-bold hover:underline">Ver comprobante original →</a>
                        </div>
                    </div>
                </div>
            </x-card>

            {{-- Acciones --}}
            <x-card class="bg-surface-50">
                <div class="p-2 space-y-2">
                    <x-btn variant="primary" size="sm" class="w-full justify-center" icon="printer">Imprimir comprobante</x-btn>
                    <x-btn variant="outline" size="sm" class="w-full justify-center" icon="arrow-down-tray">Descargar PDF</x-btn>
                    <x-btn variant="outline" size="sm" class="w-full justify-center text-danger-500 hover:bg-danger-50" icon="x-mark">Anular Nota de Crédito</x-btn>
                </div>
            </x-card>
        </div>
    </div>
</div>
@endsection
