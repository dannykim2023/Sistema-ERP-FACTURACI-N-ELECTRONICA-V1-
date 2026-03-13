@extends('layouts.app')

@section('title', 'Nueva Factura de Compra')

@section('page-header')
    <x-page-header title="Nueva Factura de Compra" description="Registrar factura de proveedor">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('purchases.bills.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<x-invoice-form 
    type="factura" 
    title="Nueva Factura de Compra" 
    route="{{ route('purchases.bills.index') }}" 
    :showTypeToggle="false"
    mode="purchases"
/>
@endsection
