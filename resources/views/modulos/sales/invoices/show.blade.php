@extends('layouts.app')
@section('title', 'Comprobante ' . $invoice->series . '-' . $invoice->number)

@section('page-header')
    <x-page-header :title="'Comprobante ' . $invoice->series . '-' . $invoice->number" :description="'Detalles del comprobante electrónico'">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-uturn-left" href="{{ route('sales.invoices.index') }}">Volver</x-btn>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">PDF</x-btn>
            <x-btn variant="outline" size="sm" icon="paper-airplane" href="#">Enviar</x-btn>
            <x-btn variant="danger" size="sm" icon="x-circle" href="#">Anular</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Detalle Principal --}}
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
                        <x-badge :text="ucfirst($invoice->status)" :color="[
                            'pagada' => 'success',
                            'pendiente' => 'warning',
                            'parcial' => 'warning',
                            'anulada' => 'danger',
                        ][$invoice->status] ?? 'default'" class="mb-2" />
                        <h1 class="text-2xl font-black text-surface-800 tracking-tight">{{ $invoice->series }}-{{ $invoice->number }}</h1>
                        <p class="text-xs text-surface-400 font-medium uppercase">{{ $invoice->type }} ELECTRÓNICA</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                    <div class="col-span-2">
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Cliente</p>
                        <p class="font-bold text-surface-800 text-base">{{ $invoice->contact->name }}</p>
                        <p class="text-sm text-surface-500">{{ $invoice->contact->document_type }}: {{ $invoice->contact->document_number }}</p>
                        <p class="text-xs text-surface-400 italic mt-1">{{ $invoice->contact->address }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Fecha Emisión</p>
                        <p class="font-bold text-surface-800 text-sm">{{ $invoice->issue_date->format('d M, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Moneda</p>
                        <p class="font-bold text-surface-800 text-sm">Soles (PEN)</p>
                    </div>
                </div>

                <x-table :headers="[
                    ['label' => 'Item / Descripción'],
                    ['label' => 'Cant.', 'class' => 'text-center'],
                    ['label' => 'Prec. Unit', 'class' => 'text-right'],
                    ['label' => 'Total', 'class' => 'text-right'],
                ]">
                    @foreach($invoice->items as $item)
                        <tr>
                            <td class="p-4">
                                <p class="font-bold text-surface-800 text-sm">{{ $item->product->name }}</p>
                                <p class="text-xs text-surface-400">SKU: {{ $item->product->sku }}</p>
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
                            <span class="text-surface-800 font-medium">S/ {{ number_format($invoice->total_amount - $invoice->total_igv, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm py-1 border-b border-surface-50">
                            <span class="text-surface-500">IGV (18%)</span>
                            <span class="text-surface-800 font-medium">S/ {{ number_format($invoice->total_igv, 2) }}</span>
                        </div>
                        <div class="flex justify-between py-2 items-center bg-primary-50 px-3 rounded-lg mt-2 font-mono">
                            <span class="font-bold text-primary-700">Total</span>
                            <span class="text-2xl font-black text-primary-600 tracking-tighter">S/ {{ number_format($invoice->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </x-card>

            {{-- Pagos --}}
            <x-card title="Pagos Registrados">
                @if($invoice->payments->count() > 0)
                    <x-table :headers="[['label' => 'Fecha'], ['label' => 'Método'], ['label' => 'Referencia'], ['label' => 'Monto', 'class' => 'text-right']]">
                        @foreach($invoice->payments as $payment)
                            <tr>
                                <td class="p-3 text-sm">{{ $payment->created_at->format('d/m/Y') }}</td>
                                <td class="p-3 text-sm capitalize">{{ $payment->payment_method }}</td>
                                <td class="p-3 text-sm text-surface-500">{{ $payment->reference ?: '-' }}</td>
                                <td class="p-3 text-right font-bold">S/ {{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </x-table>
                @else
                    <div class="text-center py-6">
                        <p class="text-sm text-surface-400">No hay pagos registrados para este comprobante.</p>
                        <x-btn variant="outline" size="sm" class="mt-4" icon="plus">Registrar Pago</x-btn>
                    </div>
                @endif
            </x-card>
        </div>

        {{-- Sidebar Información / Estado --}}
        <div class="space-y-6">
            <x-card title="Estado SUNAT">
                <div class="flex items-center gap-4 p-4 bg-success-50 rounded-xl border border-success-100 mb-4">
                    <div class="w-10 h-10 rounded-full bg-success-100 flex items-center justify-center text-success-600">
                        <x-icon name="check-circle" class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-bold text-success-800">Aceptada por SUNAT</p>
                        <p class="text-xs text-success-600">El comprobante ha sido validado correctamente.</p>
                    </div>
                </div>
                <x-btn variant="outline" size="sm" class="w-full" icon="arrow-path">Consultar Estado</x-btn>
            </x-card>

            <x-card title="Acciones Rápidas">
                <div class="grid grid-cols-2 gap-2">
                    <x-btn variant="outline" size="sm" class="justify-center" icon="printer">Imprimir</x-btn>
                    <x-btn variant="outline" size="sm" class="justify-center" icon="paper-airplane">WhatsApp</x-btn>
                    <x-btn variant="outline" size="sm" class="justify-center col-span-2" icon="document-duplicate">Generar NC</x-btn>
                </div>
            </x-card>
        </div>
    </div>
@endsection
