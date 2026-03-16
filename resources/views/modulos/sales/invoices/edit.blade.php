@extends('layouts.app')
@section('title', 'Editar Comprobante — ' . $invoice->number)

@section('page-header')
    <x-page-header title="Editar Comprobante" :description="'Modificando el documento ' . $invoice->number">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('sales.invoices.index') }}">
                Volver al listado
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="max-w-full mx-auto">
        <x-invoice-form 
            :type="$invoice->type"
            title="Editar Comprobante"
            :contacts="$contacts"
            :products="$products"
            :initialData="$invoice"
            :indexRoute="route('sales.invoices.index')"
        />
    </div>
@endsection
