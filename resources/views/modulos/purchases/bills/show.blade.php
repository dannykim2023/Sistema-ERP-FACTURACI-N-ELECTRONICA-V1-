@extends('layouts.app')
@section('title', 'Factura de Compra ' . $purchaseInvoice->number)

@section('page-header')
    <x-page-header :title="'Factura de Compra ' . $purchaseInvoice->number" description="Detalles de la factura al proveedor">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-uturn-left" href="{{ route('purchases.purchase-invoices.index') }}">Volver</x-btn>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">Exportar</x-btn>
            <x-btn variant="danger" size="sm" icon="x-circle" href="#">Anular</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <div class="flex justify-between items-start mb-8 pb-6 border-b border-surface-100">
                    <div class="flex gap-4">
                        <div class="w-16 h-16 bg-primary-600 rounded-xl flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-primary-500/20">AD</div>
                        <div>
                            <h2 class="font-bold text-surface-800 text-xl">AGENCIA DN</h2>
                            <p class="text-sm text-surface-500">RUC: 10733588121</p>
                            <p class="text-xs text-surface-400">Lima, Perú</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <x-badge :text="ucfirst($purchaseInvoice->status)" :color="[
                            'pagada' => 'success',
                            'pendiente' => 'warning',
                            'anulada' => 'danger',
                        ][$purchaseInvoice->status] ?? 'default'" class="mb-2" />
                        <h1 class="text-2xl font-black text-surface-800 tracking-tight">{{ $purchaseInvoice->number }}</h1>
                        <p class="text-xs text-surface-400 font-medium uppercase">Factura de Compra</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                    <div class="col-span-2">
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Proveedor</p>
                        <p class="font-bold text-surface-800 text-base">{{ $purchaseInvoice->contact->name }}</p>
                        <p class="text-sm text-surface-500">{{ $purchaseInvoice->contact->document_type ?? 'DNI/RUC' }}: {{ $purchaseInvoice->contact->document_number }}</p>
                        <p class="text-xs text-surface-400 italic mt-1">{{ $purchaseInvoice->contact->address }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Fecha Emisión</p>
                        <p class="font-bold text-surface-800 text-sm">{{ $purchaseInvoice->issue_date->format('d M, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Fecha Vencimiento</p>
                        <p class="font-bold text-surface-800 text-sm">{{ $purchaseInvoice->due_date ? $purchaseInvoice->due_date->format('d M, Y') : '-' }}</p>
                    </div>
                </div>

                <x-table :headers="[
                    ['label' => 'Item / Descripción'],
                    ['label' => 'Cant.', 'class' => 'text-center'],
                    ['label' => 'Prec. Unit', 'class' => 'text-right'],
                    ['label' => 'Total', 'class' => 'text-right'],
                ]">
                    @foreach($purchaseInvoice->items as $item)
                        <tr>
                            <td class="p-4">
                                <p class="font-bold text-surface-800 text-sm">{{ $item->product ? $item->product->name : $item->name }}</p>
                                @if($item->product)
                                    <p class="text-xs text-surface-400">SKU: {{ $item->product->sku ?? '-' }}</p>
                                @endif
                            </td>
                            <td class="p-4 text-center font-semibold text-surface-600 text-sm">{{ $item->quantity }}</td>
                            <td class="p-4 text-right text-surface-600 text-sm">S/ {{ number_format($item->unit_price, 2) }}</td>
                            <td class="p-4 text-right font-bold text-surface-800 text-sm">S/ {{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </x-table>

                <div class="flex justify-end mt-6">
                    <div class="w-full md:w-64 space-y-2">
                        <div class="flex justify-between text-sm py-1 border-b border-surface-50">
                            <span class="text-surface-500">Subtotal</span>
                            <span class="text-surface-800 font-medium">S/ {{ number_format($purchaseInvoice->total_amount / 1.18, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm py-1 border-b border-surface-50">
                            <span class="text-surface-500">IGV (18%)</span>
                            <span class="text-surface-800 font-medium">S/ {{ number_format($purchaseInvoice->total_amount - ($purchaseInvoice->total_amount / 1.18), 2) }}</span>
                        </div>
                        <div class="flex justify-between py-2 items-center bg-primary-50 px-3 rounded-lg mt-2 font-mono">
                            <span class="font-bold text-primary-700">Total</span>
                            <span class="text-2xl font-black text-primary-600 tracking-tighter">S/ {{ number_format($purchaseInvoice->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card title="Pagos Registrados">
                @php
                    $totalPaid = $purchaseInvoice->payments->sum('amount');
                    $balance = $purchaseInvoice->total_amount - $totalPaid;
                @endphp
                
                @if($purchaseInvoice->payments->count() > 0)
                    <x-table :headers="[['label' => 'Fecha'], ['label' => 'Método'], ['label' => 'Referencia'], ['label' => 'Monto', 'class' => 'text-right']]">
                        @foreach($purchaseInvoice->payments as $payment)
                            <tr>
                                <td class="p-3 text-sm">{{ $payment->created_at->format('d/m/Y') }}</td>
                                <td class="p-3 text-sm capitalize">{{ $payment->payment_method }}</td>
                                <td class="p-3 text-sm text-surface-500">{{ $payment->transaction_number ?? '-' }}</td>
                                <td class="p-3 text-right font-bold">S/ {{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </x-table>
                    <div class="mt-4 p-4 bg-surface-50 rounded-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-sm text-surface-500">Total Pagado:</span>
                                <span class="ml-2 font-bold text-success-600">S/ {{ number_format($totalPaid, 2) }}</span>
                            </div>
                            <div>
                                <span class="text-sm text-surface-500">Por Pagar:</span>
                                <span class="ml-2 font-bold text-surface-800">S/ {{ number_format($balance, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-6">
                        <p class="text-sm text-surface-400">No hay pagos registrados para esta factura.</p>
                        <x-btn variant="outline" size="sm" class="mt-4" icon="plus">Registrar Pago</x-btn>
                    </div>
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Resumen">
                <div class="space-y-4">
                    <div class="p-4 bg-surface-50 rounded-lg">
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-2">Total Factura</p>
                        <p class="text-3xl font-black text-surface-800">S/ {{ number_format($purchaseInvoice->total_amount, 2) }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-success-50 rounded-lg text-center">
                            <p class="text-xs text-success-600 mb-1">Pagado</p>
                            <p class="text-lg font-bold text-success-700">S/ {{ number_format($totalPaid, 2) }}</p>
                        </div>
                        <div class="p-3 bg-warning-50 rounded-lg text-center">
                            <p class="text-xs text-warning-600 mb-1">Por Pagar</p>
                            <p class="text-lg font-bold text-warning-700">S/ {{ number_format($balance, 2) }}</p>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card title="Acciones Rápidas">
                <div class="space-y-2">
                    <a href="{{ route('purchases.purchase-invoices.edit', $purchaseInvoice) }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-surface-50 transition-colors">
                        <x-icon name="pencil" class="w-5 h-5 text-surface-400" />
                        <span class="text-sm text-surface-700">Editar Factura</span>
                    </a>
                    <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-surface-50 transition-colors">
                        <x-icon name="printer" class="w-5 h-5 text-surface-400" />
                        <span class="text-sm text-surface-700">Imprimir</span>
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
                        <dt class="text-surface-500">Serie:</dt>
                        <dd class="font-medium text-surface-800">{{ $purchaseInvoice->serie }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-surface-500">Número:</dt>
                        <dd class="font-medium text-surface-800">{{ $purchaseInvoice->number }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-surface-500">Creado:</dt>
                        <dd class="font-medium text-surface-800">{{ $purchaseInvoice->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-surface-500">Actualizado:</dt>
                        <dd class="font-medium text-surface-800">{{ $purchaseInvoice->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>
    </div>
@endsection
