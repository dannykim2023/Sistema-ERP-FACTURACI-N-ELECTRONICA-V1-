@extends('layouts.app')
@section('title', 'Nota de Venta ' . $salesNote->series . '-' . str_pad($salesNote->number, 6, '0', STR_PAD_LEFT))

@section('page-header')
    <div x-data="{ convertUrl: '{{ route('sales.sales-notes.convert', $salesNote) }}' }">
        <form x-ref="convertForm" method="POST" :action="convertUrl" style="display: none;">
            @csrf
        </form>
        <x-page-header :title="'Nota de Venta ' . $salesNote->series . '-' . str_pad($salesNote->number, 6, '0', STR_PAD_LEFT)" :description="'Detalles de la nota de venta'">
            <x-slot:actions>
                <x-btn variant="outline" size="sm" icon="arrow-uturn-left" href="{{ route('sales.sales-notes.index') }}">Volver</x-btn>
                <x-btn variant="outline" size="sm" icon="printer" href="#">Imprimir</x-btn>
                
                @if($salesNote->status !== 'convertida')
                    <x-btn variant="primary" size="sm" icon="document-check" @click="$refs.convertForm.submit();">Convertir a FC/BV</x-btn>
                @endif
                
                @if($salesNote->status !== 'anulada')
                    <form action="{{ route('sales.sales-notes.destroy', $salesNote) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas anular esta nota de venta y regresar el stock?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-danger-50 text-danger-600 font-medium rounded-lg shadow-sm border border-danger-200 hover:bg-danger-100 transition-colors text-sm flex items-center gap-2">
                            <x-icon name="trash" class="w-4 h-4" /> Anular
                        </button>
                    </form>
                @endif
            </x-slot:actions>
        </x-page-header>
    </div>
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
                        <x-badge :text="ucfirst($salesNote->status)" :variant="$salesNote->status === 'emitida' ? 'success' : ($salesNote->status === 'convertida' ? 'info' : 'danger')" class="mb-2" />
                        <h1 class="text-2xl font-black text-surface-800 tracking-tight">{{ $salesNote->series }}-{{ str_pad($salesNote->number, 6, '0', STR_PAD_LEFT) }}</h1>
                        <p class="text-xs text-surface-400 font-medium uppercase">NOTA DE VENTA</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                    <div class="col-span-2">
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Cliente</p>
                        <p class="font-bold text-surface-800 text-base">{{ optional($salesNote->contact)->name }}</p>
                        <p class="text-sm text-surface-500">{{ optional($salesNote->contact)->document_type }}: {{ optional($salesNote->contact)->document_number }}</p>
                        <p class="text-xs text-surface-400 italic mt-1">{{ optional($salesNote->contact)->address }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Fecha Emisión</p>
                        <p class="font-bold text-surface-800 text-sm">{{ \Carbon\Carbon::parse($salesNote->issue_date)->format('d M, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Moneda</p>
                        <p class="font-bold text-surface-800 text-sm">Soles (PEN)</p>
                    </div>
                </div>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-surface-200">
                            <th class="p-4 text-xs font-semibold text-surface-500 uppercase tracking-wider">Item / Descripción</th>
                            <th class="p-4 text-xs font-semibold text-surface-500 uppercase tracking-wider text-center">Cant.</th>
                            <th class="p-4 text-xs font-semibold text-surface-500 uppercase tracking-wider text-right">Prec. Unit</th>
                            <th class="p-4 text-xs font-semibold text-surface-500 uppercase tracking-wider text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-100">
                        @foreach($salesNote->items as $item)
                            <tr class="hover:bg-surface-50 transition-colors">
                                <td class="p-4">
                                    <p class="font-bold text-surface-800 text-sm">{{ $item->name ?: optional($item->product)->name }}</p>
                                    @if(optional($item->product)->sku)
                                        <p class="text-xs text-surface-400">SKU: {{ $item->product->sku }}</p>
                                    @endif
                                </td>
                                <td class="p-4 text-center font-semibold text-surface-600 text-sm">{{ $item->quantity }}</td>
                                <td class="p-4 text-right text-surface-600 text-sm">S/ {{ number_format($item->unit_price, 2) }}</td>
                                <td class="p-4 text-right font-bold text-surface-800 text-sm">S/ {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="flex justify-end mt-6">
                    <div class="w-full md:w-64 space-y-2">
                        <div class="flex justify-between text-sm py-1 border-b border-surface-50">
                            <span class="text-surface-500">Subtotal</span>
                            <span class="text-surface-800 font-medium">S/ {{ number_format($salesNote->subtotal, 2) }}</span>
                        </div>
                        @if($salesNote->discount_amount > 0)
                        <div class="flex justify-between text-sm py-1 border-b border-surface-50">
                            <span class="text-surface-500">Descuentos</span>
                            <span class="text-surface-800 font-medium">-S/ {{ number_format($salesNote->discount_amount, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between py-2 items-center bg-primary-50 px-3 rounded-lg mt-2 font-mono">
                            <span class="font-bold text-primary-700">Total</span>
                            <span class="text-2xl font-black text-primary-600 tracking-tighter">S/ {{ number_format($salesNote->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </x-card>

            @if($salesNote->notes)
            <x-card title="Notas / Observaciones">
                <p class="text-sm text-surface-600">{{ $salesNote->notes }}</p>
            </x-card>
            @endif
        </div>

        {{-- Sidebar Información / Estado --}}
        <div class="space-y-6">
            @if($salesNote->status === 'convertida' && $salesNote->invoice)
                <x-card title="Comprobante Relacionado">
                    <div class="flex items-center gap-4 p-4 bg-info-50 rounded-xl border border-info-100 mb-4">
                        <div class="w-10 h-10 rounded-full bg-info-100 flex items-center justify-center text-info-600">
                            <x-icon name="document-text" class="w-6 h-6" />
                        </div>
                        <div>
                            <p class="text-sm font-bold text-info-800">Convertido a Comprobante</p>
                            <a href="{{ route('sales.invoices.show', $salesNote->invoice) }}" class="text-xs text-info-600 hover:underline font-semibold flex items-center gap-1">
                                Ver {{ $salesNote->invoice->series }}-{{ $salesNote->invoice->number }}
                                <x-icon name="arrow-right" class="w-3 h-3 inline-block" />
                            </a>
                        </div>
                    </div>
                </x-card>
            @elseif($salesNote->status === 'emitida')
                <x-card title="Conversión">
                    <p class="text-sm text-surface-500 mb-4">Esta nota de venta descuenta stock, pero no tiene validez fiscal. Conviértela a Boleta o Factura para declararla.</p>
                    <x-btn variant="primary" class="w-full justify-center" onclick="document.querySelector('[x-ref=convertForm]').submit();">
                        <x-icon name="document-check" class="w-4 h-4 mr-2" />
                        Emitir FC/BV
                    </x-btn>
                </x-card>
            @endif

            <x-card title="Acciones Rápidas">
                <div class="grid grid-cols-2 gap-2">
                    <x-btn variant="outline" size="sm" class="justify-center" icon="printer">Imprimir</x-btn>
                    <x-btn variant="outline" size="sm" class="justify-center" icon="paper-airplane">WhatsApp</x-btn>
                </div>
            </x-card>
        </div>
    </div>
@endsection
