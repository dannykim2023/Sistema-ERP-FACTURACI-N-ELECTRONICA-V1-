@extends('layouts.app')

@section('title', 'Nueva Cotización')

@section('page-header')
    <x-page-header title="Nueva Cotización" description="Crear cotización de venta">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.quotes.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<x-invoice-form type="cotizacion" title="Nueva Cotización" route="{{ route('sales.quotes.index') }}" :showTypeToggle="false" />
@endsection
