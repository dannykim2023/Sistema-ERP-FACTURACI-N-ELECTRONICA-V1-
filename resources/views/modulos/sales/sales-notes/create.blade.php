@extends('layouts.app')

@section('title', 'Nueva Nota de Venta')

@section('page-header')
    <x-page-header title="Nueva Nota de Venta" description="Nota de venta al contado">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.sales-notes.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<x-invoice-form 
    type="notaventa" 
    title="Nueva Nota de Venta" 
    route="{{ route('sales.sales-notes.index') }}" 
    :showTypeToggle="false" 
/>
@endsection
