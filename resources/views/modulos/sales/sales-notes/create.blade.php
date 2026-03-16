@extends('layouts.app')
@section('title', 'Nueva Nota de Venta')
@section('page-header')
    <x-page-header title="Nueva Nota de Venta" description="Registra una venta sin comprobante fiscal">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.sales-notes.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-invoice-form 
        type="notaventa" 
        :showTypeToggle="false" 
        :number="$nextNumber"
        :contacts="$contacts"
        :products="$products"
        storeRoute="{{ route('sales.sales-notes.store') }}"
        indexRoute="{{ route('sales.sales-notes.index') }}" 
    />
@endsection
