@extends('layouts.app')

@section('title', 'Nueva Factura')

@section('page-header')
    <x-page-header title="Nueva Factura de Venta" description="Crear comprobante de venta">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.invoices.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<x-invoice-form type="factura" title="Nueva Factura" route="{{ route('sales.invoices.index') }}" />
@endsection
