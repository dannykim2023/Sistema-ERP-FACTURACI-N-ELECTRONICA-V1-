@extends('layouts.app')
@section('title', 'Nueva Nota de Crédito')
@section('page-header')
    <x-page-header title="Nueva Nota de Crédito" description="Emite una nota de crédito vinculada a un comprobante de venta">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.credit-notes.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="max-w-full mx-auto">
        <x-invoice-form 
            type="notacredito" 
            :showTypeToggle="false" 
            :contacts="$selectedInvoice ? [$selectedInvoice->contact] : $contacts"
            :products="$products"
            :number="$nextNumberFormatted"
            :storeRoute="route('sales.credit-notes.store')"
            :indexRoute="route('sales.credit-notes.index')"
            :initialData="[
                'type' => 'notacredito',
                'number' => $nextNumberFormatted,
                'contact' => $selectedInvoice?->contact,
                'contact_id' => $selectedInvoice?->contact_id,
                'invoice_id' => $selectedInvoice?->id,
                'reason_code' => '01',
                'issue_date' => date('Y-m-d'),
                'has_refund' => false,
                'refund_method' => 'efectivo',
                'refund_amount' => $selectedInvoice?->total_amount ?? 0,
                'refund_reference' => '',
                'items' => $selectedInvoice ? $selectedInvoice->items->map(function($item) {
                    return [
                        'product_id' => $item->product_id,
                        'name' => $item->name,
                        'description' => $item->description,
                        'quantity' => (float)$item->quantity,
                        'unit_price' => (float)$item->unit_price,
                        'discount' => 0,
                        'tax' => 18
                    ];
                })->toArray() : [['product_id' => '', 'name' => '', 'quantity' => 1, 'unit_price' => 0]]
            ]"
        >
            <x-slot:top>
                {{-- Card de Selección de Comprobante --}}
                <div class="bg-white rounded-xl shadow-sm border border-surface-200 p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-end">
                        <div class="lg:col-span-2">
                            <label class="block text-[10px] font-black text-surface-400 uppercase mb-2">Comprobante de Origen (Referencia)</label>
                            <select 
                                onchange="window.location.search = this.value ? '?invoice_id=' + this.value : ''"
                                class="w-full rounded-lg border border-surface-300 bg-white px-3 py-2.5 text-sm text-surface-800 outline-none focus:ring-2 focus:ring-primary-500/20"
                            >
                                <option value="">-- Seleccionar Factura o Boleta --</option>
                                @foreach($invoices as $inv)
                                    <option value="{{ $inv->id }}" {{ $selectedInvoice && $selectedInvoice->id == $inv->id ? 'selected' : '' }}>
                                        {{ $inv->series }}-{{ str_pad($inv->number, 8, '0', STR_PAD_LEFT) }} | {{ $inv->contact->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
    
                        <div>
                            <label class="block text-[10px] font-black text-surface-400 uppercase mb-2">Motivo SUNAT</label>
                            <select x-model="extraData.reason_code" class="w-full rounded-lg border border-surface-300 bg-white px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-primary-500/20">
                                @foreach($reasons as $code => $label)
                                    <option value="{{ $code }}">{{ $code }} - {{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Bloque 2: Devolución de Dinero --}}
                <div class="bg-white rounded-xl shadow-sm border border-surface-200 p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <input type="checkbox" x-model="extraData.has_refund" id="has_refund_checkbox" class="w-5 h-5 text-primary-600 border-surface-300 rounded focus:ring-primary-500">
                        <label for="has_refund_checkbox" class="text-sm font-bold text-surface-800 cursor-pointer select-none">
                            Registrar devolución de dinero al cliente por esta nota de crédito
                        </label>
                    </div>
    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 transition-all" :class="!extraData.has_refund ? 'opacity-40 grayscale pointer-events-none' : ''">
                        <div>
                            <label class="block text-[10px] font-bold text-surface-400 uppercase mb-2">Método de Reembolso</label>
                            <select x-model="extraData.refund_method" class="w-full rounded-lg border border-surface-300 bg-white px-3 py-2.5 text-sm outline-none">
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia Bancaria</option>
                                <option value="tarjeta">Tarjeta de Débito/Crédito</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-surface-400 uppercase mb-2">Monto a Devolver</label>
                            <input type="number" x-model.number="extraData.refund_amount" step="0.01" class="w-full rounded-lg border border-surface-300 bg-white px-3 py-2.5 text-sm outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-surface-400 uppercase mb-2">Referencia / N° Op.</label>
                            <input type="text" x-model="extraData.refund_reference" placeholder="Opcional..." class="w-full rounded-lg border border-surface-300 bg-white px-3 py-2.5 text-sm outline-none">
                        </div>
                    </div>
                </div>
            </x-slot:top>
        </x-invoice-form>
    </div>
@endsection
