@extends('layouts.app')
@section('title', 'Detalle de Nota de Crédito de Compra')

@section('page-header')
    <x-page-header title="Nota de Crédito {{ $purchaseCreditNote->series }}-{{ str_pad($purchaseCreditNote->number, 8, '0', STR_PAD_LEFT) }}" description="Visualizando detalle de devolución a proveedor">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('purchases.credit-notes.index') }}">Volver</x-btn>
            <x-btn variant="primary" size="sm" icon="printer" onclick="window.print()">Imprimir</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-surface-800">Nota de Crédito de Compra</h2>
                        <p class="text-surface-500 text-sm mt-1">N° {{ $purchaseCreditNote->series }}-{{ str_pad($purchaseCreditNote->number, 8, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="text-right">
                        <x-badge :text="$purchaseCreditNote->status === 'accepted' ? 'Aceptada' : 'Anulada'" 
                                 :color="$purchaseCreditNote->status === 'accepted' ? 'success' : 'danger'" class="mb-2" />
                        <p class="text-surface-500 text-sm">Emisión: {{ $purchaseCreditNote->issue_date->format('d/m/Y') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 p-4 bg-surface-50 rounded-lg mb-6">
                    <div>
                        <p class="text-xs font-bold text-surface-400 uppercase tracking-wider mb-1">Proveedor</p>
                        <p class="font-medium text-surface-800">{{ $purchaseCreditNote->contact->name }}</p>
                        <p class="text-sm text-surface-500">{{ $purchaseCreditNote->contact->document_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-surface-400 uppercase tracking-wider mb-1">Motivo SUNAT</p>
                        <p class="font-medium text-surface-800">Cód: {{ $purchaseCreditNote->reason_code }}</p>
                        <p class="text-sm text-surface-500">{{ $purchaseCreditNote->reason_description ?? 'S/D' }}</p>
                    </div>
                </div>

                <div class="mt-8 border-t border-surface-200">
                    <table class="w-full text-left mt-4 text-sm">
                        <thead class="text-xs text-surface-400 uppercase font-black tracking-wider border-b border-surface-200">
                            <tr>
                                <th class="py-3 px-2">Detalle / Producto</th>
                                <th class="py-3 px-2 text-right">Cant.</th>
                                <th class="py-3 px-2 text-right">Precio Unit.</th>
                                <th class="py-3 px-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-100">
                            @foreach($purchaseCreditNote->items as $item)
                                <tr>
                                    <td class="py-4 px-2">
                                        <p class="font-medium text-surface-800">{{ $item->name }}</p>
                                        @if($item->description)
                                            <p class="text-xs text-surface-500 mt-0.5">{{ $item->description }}</p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-2 text-right text-surface-600">{{ number_format($item->quantity, 2) }}</td>
                                    <td class="py-4 px-2 text-right text-surface-600">S/ {{ number_format($item->unit_price, 2) }}</td>
                                    <td class="py-4 px-2 text-right font-medium text-surface-800">S/ {{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-surface-200 text-right">
                            <tr>
                                <td colspan="3" class="py-3 px-2 text-surface-500">IGV (18%)</td>
                                <td class="py-3 px-2 font-medium text-surface-800">S/ {{ number_format($purchaseCreditNote->total_igv, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="py-3 px-2 font-bold text-surface-800 text-base">Total</td>
                                <td class="py-3 px-2 font-black text-primary-600 text-lg">S/ {{ number_format($purchaseCreditNote->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Factura Afectada">
                @if($purchaseCreditNote->purchaseInvoice)
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('purchases.purchase-invoices.show', $purchaseCreditNote->purchaseInvoice) }}" class="flex items-center gap-3 p-3 rounded-lg border border-surface-200 hover:border-primary-300 hover:bg-primary-50 hover:text-primary-700 transition-colors group">
                            <div class="w-10 h-10 rounded bg-primary-100 text-primary-600 flex items-center justify-center group-hover:bg-primary-200">
                                <x-icon name="document-text" class="w-5 h-5" />
                            </div>
                            <div>
                                <p class="font-medium text-surface-800 group-hover:text-primary-700 leading-none mb-1">
                                    {{ $purchaseCreditNote->purchaseInvoice->serie ?? 'F001' }}-{{ str_pad($purchaseCreditNote->purchaseInvoice->number, 8, '0', STR_PAD_LEFT) }}
                                </p>
                                <p class="text-xs text-surface-500">Emitida el {{ $purchaseCreditNote->purchaseInvoice->issue_date->format('d/m/Y') }}</p>
                            </div>
                        </a>
                    </div>
                @else
                    <p class="text-sm text-surface-500 italic">No hay factura vinculada directamente.</p>
                @endif
            </x-card>

            @if($purchaseCreditNote->refund_amount > 0)
                <x-card title="Ingreso / Devolución Registrada">
                    <div class="flex items-start gap-4 p-4 rounded-xl bg-green-50/50 border border-green-100">
                        <div class="p-2 bg-green-100 rounded-lg text-green-600 flex-shrink-0">
                            <x-icon name="arrow-down-tray" class="w-5 h-5" />
                        </div>
                        <div>
                            <p class="text-sm font-bold text-green-800 mb-1">Reembolso Generado</p>
                            <p class="text-2xl font-black text-green-600 leading-none">S/ {{ number_format($purchaseCreditNote->refund_amount, 2) }}</p>
                            
                            <div class="mt-3 space-y-1 text-xs text-green-700/80">
                                <p><span class="font-medium">Método:</span> {{ ucfirst($purchaseCreditNote->refund_method) }}</p>
                                @if($purchaseCreditNote->refund_reference)
                                    <p><span class="font-medium">N° Operación:</span> {{ $purchaseCreditNote->refund_reference }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </x-card>
            @endif
        </div>
    </div>
@endsection
