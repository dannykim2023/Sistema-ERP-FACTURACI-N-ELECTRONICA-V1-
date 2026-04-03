@extends('layouts.app')

@section('title', 'Nueva Factura de Compra')

@section('page-header')
    <x-page-header title="Nueva Factura de Compra" description="Registrar factura de proveedor">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('purchases.purchase-invoices.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="max-w-full mx-auto">
        <x-invoice-form 
            type="factura" 
            title="Nueva Factura de Compra" 
            route="{{ route('purchases.purchase-invoices.index') }}"
            storeRoute="{{ route('purchases.purchase-invoices.store') }}"
            :showTypeToggle="false"
            mode="purchases"
            :number="null"
            :contacts="$contacts"
            :products="$products"
            :showPayments="true"
        />
    </div>
@endsection
