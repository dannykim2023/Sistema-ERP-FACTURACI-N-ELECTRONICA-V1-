@extends('layouts.app')

@section('title', 'Nuevo Contacto')

@section('page-header')
    <x-page-header title="Nuevo Contacto" description="Registra un nuevo contacto">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="x">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" icon="check">Guardar Contacto</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-card title="Datos del Contacto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select name="person_type" label="Tipo de Persona">
                        <option value="">Seleccionar</option>
                        <option value="natural">Persona Natural</option>
                        <option value="juridica">Persona Juridica</option>
                    </x-select>
                    <x-input label="Tipo de Documento" placeholder="Seleccionar" />
                    <x-input label="Numero de Documento" placeholder="DNI/RUC" />
                    <x-input label="Nombre / Razon Social" placeholder="Nombre completo o razon social" class="md:col-span-2" />
                    <x-input label="Telefono" placeholder="+51 999 999 999" />
                    <x-input label="Email" type="email" placeholder="correo@ejemplo.com" />
                    <x-input label="Direccion" placeholder="Direccion completa" class="md:col-span-2" />
                </div>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Tipo de Contacto">
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 rounded-lg bg-surface-50 cursor-pointer">
                        <input type="checkbox" class="w-4 h-4 text-primary-500 rounded">
                        <span class="text-sm text-surface-700">Cliente</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-lg bg-surface-50 cursor-pointer">
                        <input type="checkbox" class="w-4 h-4 text-primary-500 rounded">
                        <span class="text-sm text-surface-700">Proveedor</span>
                    </label>
                </div>
            </x-card>

            <x-card title="Estado">
                <div class="flex items-center justify-between p-3 rounded-lg bg-surface-50">
                    <span class="text-sm text-surface-700">Contacto activo</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-surface-200 rounded-full peer peer-checked:bg-primary-500"></div>
                    </label>
                </div>
            </x-card>
        </div>
    </div>
@endsection
