@extends('layouts.app')
@section('title', 'Nuevo Contacto')

@section('page-header')
    <x-page-header title="Nuevo Contacto" description="Registra un cliente o proveedor en el sistema">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('contacts.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl border border-surface-200 shadow-sm p-6">
        <form method="POST" action="{{ route('contacts.index') }}">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <button type="button" class="p-4 border-2 rounded-lg text-center hover:bg-surface-50" onclick="document.getElementById('tipo_cliente').checked = true">
                    <input type="radio" name="tipo" id="tipo_cliente" value="cliente" checked class="sr-only">
                    <span class="text-sm font-medium">Cliente</span>
                </button>
                <button type="button" class="p-4 border-2 rounded-lg text-center hover:bg-surface-50" onclick="document.getElementById('tipo_proveedor').checked = true">
                    <input type="radio" name="tipo" id="tipo_proveedor" value="proveedor" class="sr-only">
                    <span class="text-sm font-medium">Proveedor</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">Tipo Documento</label>
                    <select name="tipo_documento" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        <option value="DNI">DNI</option>
                        <option value="RUC">RUC</option>
                        <option value="CE">Carnet Extranjería</option>
                        <option value="PAS">Pasaporte</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">Número Documento</label>
                    <input type="text" name="numero_documento" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" placeholder="Número de documento">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-surface-700 mb-1">Nombre / Razón Social</label>
                    <input type="text" name="nombre" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" placeholder="Nombre completo o razón social">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">Teléfono</label>
                    <input type="text" name="telefono" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" placeholder="Teléfono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">Email</label>
                    <input type="email" name="email" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" placeholder="correo@ejemplo.com">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-surface-700 mb-1">Dirección</label>
                    <input type="text" name="direccion" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" placeholder="Dirección">
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 text-white rounded-lg text-sm font-medium hover:bg-primary-600">Guardar</button>
                <a href="{{ route('contacts.index') }}" class="px-6 py-2.5 border border-surface-300 text-surface-600 rounded-lg text-sm font-medium hover:bg-surface-50">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection