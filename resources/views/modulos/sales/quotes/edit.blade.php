@extends('layouts.app')
@section('title', 'Editar Cotización — ' . $quotation->number)

@section('page-header')
    <x-page-header title="Editar Cotización" :description="'Modificando el documento ' . $quotation->number">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('sales.quotations.index') }}">
                Volver al listado
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="max-w-full mx-auto">
        <x-invoice-form 
            type="cotizacion"
            title="Editar Cotización"
            :contacts="$contacts"
            :products="$products"
            :initialData="$quotation"
            :indexRoute="route('sales.quotations.index')"
        />
    </div>
@endsection
