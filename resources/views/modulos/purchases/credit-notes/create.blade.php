@extends('layouts.app')

@section('title', 'Nueva Nota de Crédito de Compra')

@section('page-header')
    <x-page-header title="Nueva Nota de Crédito" description="Registrar nota de crédito de compra">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('purchases.credit-notes.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<x-invoice-form 
    type="notacredito" 
    title="Nueva Nota de Crédito" 
    route="{{ route('purchases.credit-notes.index') }}" 
    :showTypeToggle="false"
    mode="purchases"
/>
@endsection
