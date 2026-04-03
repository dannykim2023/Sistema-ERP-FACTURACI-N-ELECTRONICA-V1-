@extends('layouts.app')

@section('title', 'Nuevo Comprobante')

@section('page-header')
    <x-page-header title="Nuevo Comprobante de Venta" description="Emite facturas y boletas electrónicas">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.invoices.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="max-w-full mx-auto">
        @php
            $initialData = null;
            if (isset($linkedSalesNote)) {
                $initialData = [
                    'contact_id' => $linkedSalesNote->contact_id,
                    'contact' => $linkedSalesNote->contact,
                    'items' => collect($linkedSalesNote->items)->map(function($item) {
                        return [
                            'product_id' => $item->product_id,
                            'name' => $item->name,
                            'description' => $item->description,
                            'unit_price' => $item->unit_price,
                            'quantity' => $item->quantity,
                            'product' => $item->product,
                        ];
                    }),
                    'sales_note_id' => $linkedSalesNote->id
                ];
            }
        @endphp

        <x-invoice-form 
            type="factura" 
            :showTypeToggle="true" 
            route="{{ route('sales.invoices.index') }}" 
            :number="$prefix . '-' . $nextNumber" 
            :contacts="$contacts" 
            :products="$products" 
            :initialData="$initialData"
        />
    </div>
@endsection
