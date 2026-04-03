@extends('layouts.app')

@section('title', 'Editar Factura de Compra')

@section('page-header')
    <x-page-header title="Editar Factura de Compra" description="Modificar factura de proveedor">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('purchases.purchase-invoices.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="max-w-full mx-auto">
        @php
            $initialData = [
                'id' => $purchaseInvoice->id,
                'type' => 'factura',
                'number' => $purchaseInvoice->number,
                'serie' => $purchaseInvoice->serie,
                'issue_date' => $purchaseInvoice->issue_date?->format('Y-m-d'),
                'due_date' => $purchaseInvoice->due_date?->format('Y-m-d'),
                'contact' => $purchaseInvoice->contact ? [
                    'id' => $purchaseInvoice->contact->id,
                    'name' => $purchaseInvoice->contact->name,
                    'document_number' => $purchaseInvoice->contact->document_number,
                    'address' => $purchaseInvoice->contact->address,
                ] : null,
                'contact_id' => $purchaseInvoice->contact_id,
                'items' => $purchaseInvoice->items->map(function($item) {
                    return [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'name' => $item->product ? $item->product->name : $item->name,
                        'description' => $item->description ?? '',
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'subtotal' => $item->subtotal,
                    ];
                })->toArray(),
                'payments' => $purchaseInvoice->payments->map(function($payment) {
                    return [
                        'id' => $payment->id,
                        'method' => $payment->payment_method,
                        'amount' => $payment->amount,
                        'reference' => $payment->transaction_number ?? '',
                    ];
                })->toArray(),
                'status' => $purchaseInvoice->status,
            ];
        @endphp
        <x-invoice-form 
            type="factura" 
            title="Editar Factura de Compra" 
            route="{{ route('purchases.purchase-invoices.index') }}"
            storeRoute=""
            :showTypeToggle="false"
            mode="purchases"
            :number="$purchaseInvoice->number"
            :contacts="$contacts"
            :products="$products"
            :initialData="$initialData"
            :showPayments="true"
            updateRoute="{{ route('purchases.purchase-invoices.update', $purchaseInvoice) }}"
        />
    </div>
@endsection
