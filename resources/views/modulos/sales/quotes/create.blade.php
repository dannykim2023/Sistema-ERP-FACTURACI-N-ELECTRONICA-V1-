@extends('layouts.app')
@section('title', 'Nueva Cotización')
@section('page-header')
    <x-page-header title="Nueva Cotización" description="Crea una cotización para enviar a tu cliente">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.quotations.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="max-w-full mx-auto">
        <x-invoice-form
            type="cotizacion"
            :contacts="$contacts"
            :products="$products"
            :number="$number"
        />
    </div>
@endsection
