@extends('layouts.app')

@section('title', 'Comprobante ' . $invoice->number)

@section('page-header')
    <x-page-header title="Comprobante {{ $invoice->documentSeries->series }}-{{ $invoice->number }}" description="{{ $invoice->documentSeries->document_type_label }}">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('sales.invoices.index') }}">Volver</x-btn>
            <x-btn variant="outline" size="sm" icon="download">Descargar PDF</x-btn>
            <x-btn variant="primary" size="sm" icon="paper-airplane">Enviar por Email</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Información Principal --}}
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Datos del Comprobante">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-surface-400 text-xs uppercase tracking-wide">Cliente</p>
                        <p class="font-medium text-surface-800">{{ $invoice->client->name }}</p>
                        <p class="text-surface-500">{{ $invoice->client->document_type }}: {{ $invoice->client->document_number }}</p>
                    </div>
                    <div>
                        <p class="text-surface-400 text-xs uppercase tracking-wide">Fecha de Emisión</p>
                        <p class="font-medium text-surface-800">{{ $invoice->issue_date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-surface-400 text-xs uppercase tracking-wide">Estado</p>
                        @switch($invoice->status)
                            @case('emitida')
                                <x-badge text="Emitida" color="success" />
                                @break
                            @case('pagada')
                                <x-badge text="Pagada" color="info" />
                                @break
                            @case('anulada')
                                <x-badge text="Anulada" color="danger" />
                                @break
                        @endswitch
                    </div>
                    <div>
                        <p class="text-surface-400 text-xs uppercase tracking-wide">Estado SUNAT</p>
                        @switch($invoice->sunat_status)
                            @case('pendiente')
                                <x-badge text="Pendiente" color="warning" />
                                @break
                            @case('aceptada')
                                <x-badge text="Aceptada" color="success" />
                                @break
                            @case('rechazada')
                                <x-badge text="Rechazada" color="danger" />
                                @break
                        @endswitch
                    </div>
                </div>
            </x-card>

            <x-card title="Detalle de Productos" :padding="false">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-surface-100 bg-surface-50/50">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-surface-400 uppercase">#</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-surface-400 uppercase">Producto</th>
                            <th class="text-center px-4 py-3 text-xs font-semibold text-surface-400 uppercase">Cant.</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-surface-400 uppercase">Precio</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-surface-400 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-50">
                        @foreach($invoice->items as $item)
                            <tr>
                                <td class="px-4 py-3 text-surface-400">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-surface-800">{{ $item->description }}</p>
                                    @if($item->product)
                                        <p class="text-xs text-surface-400">Código: {{ $item->product->code }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right">S/ {{ number_format($item->price, 2) }}</td>
                                <td class="px-4 py-3 text-right font-medium">S/ {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-card>

            {{-- Pagos --}}
            @if($invoice->payments->count() > 0)
            <x-card title="Pagos Registrados" :padding="false">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-surface-100 bg-surface-50/50">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-surface-400 uppercase">Fecha</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-surface-400 uppercase">Método</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-surface-400 uppercase">Referencia</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-surface-400 uppercase">Monto</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-50">
                        @foreach($invoice->payments as $payment)
                            <tr>
                                <td class="px-4 py-3">{{ $payment->payment_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">{{ $payment->payment_method_label }}</td>
                                <td class="px-4 py-3 text-surface-500">{{ $payment->reference ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-medium text-green-600">S/ {{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-card>
            @endif
        </div>

        {{-- Resumen --}}
        <div class="space-y-6">
            <x-card title="Totales">
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">Subtotal</span>
                        <span class="font-medium">S/ {{ number_format($invoice->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">IGV (18%)</span>
                        <span class="font-medium">S/ {{ number_format($invoice->tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">Descuento</span>
                        <span class="font-medium">S/ 0.00</span>
                    </div>
                    <div class="border-t border-surface-200 pt-3">
                        <div class="flex justify-between">
                            <span class="font-bold text-surface-900">Total</span>
                            <span class="text-xl font-bold text-primary-600">S/ {{ number_format($invoice->total, 2) }}</span>
                        </div>
                    </div>
                    
                    @if($invoice->payments->count() > 0)
                    <div class="border-t border-surface-200 pt-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-surface-500">Pagado</span>
                            <span class="font-medium text-green-600">S/ {{ number_format($invoice->total_paid, 2) }}</span>
                        </div>
                        @if($invoice->pending_amount > 0)
                        <div class="flex justify-between text-sm mt-1">
                            <span class="text-surface-500">Pendiente</span>
                            <span class="font-medium text-amber-600">S/ {{ number_format($invoice->pending_amount, 2) }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </x-card>

            <x-card title="Acciones">
                <div class="space-y-2">
                    <button class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Descargar PDF
                    </button>
                    <button class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-surface-100 text-surface-700 rounded-lg hover:bg-surface-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Enviar por Email
                    </button>
                    @if($invoice->status === 'emitida')
                    <button class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Registrar Pago
                    </button>
                    <form action="{{ route('sales.invoices.destroy', $invoice) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors" onclick="return confirm('¿Estás seguro de eliminar este comprobante?')">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                            Anular Comprobante
                        </button>
                    </form>
                    @endif
                </div>
            </x-card>
        </div>
    </div>
@endsection
