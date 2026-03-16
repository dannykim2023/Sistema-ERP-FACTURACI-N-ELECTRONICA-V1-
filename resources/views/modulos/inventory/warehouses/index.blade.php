@extends('layouts.app')
@section('title', 'Almacenes')
@section('page-header')
    <x-page-header title="Almacenes" description="Gestiona tus almacenes">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-warehouse')">Nuevo Almacén</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Nombre'],
            ['label' => 'Dirección'],
            ['label' => 'Responsable'],
            ['label' => '', 'class' => 'w-24']
        ]">
            <tr class="hover:bg-surface-50/50 transition-colors group">
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-primary-100 text-primary-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        </div>
                        <span class="font-medium text-surface-800">Almacén Principal</span>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-surface-600">Av. Principal 123, Lima</td>
                <td class="px-4 py-3.5 text-surface-600">Juan García</td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button @click="$dispatch('open-modal-warehouse')" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                        <button @click="$dispatch('open-modal-delete-confirm')" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50 transition-colors group">
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        </div>
                        <span class="font-medium text-surface-800">Almacén Secundario</span>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-surface-600">Av. Industrial 456, Lima</td>
                <td class="px-4 py-3.5 text-surface-600">María López</td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button @click="$dispatch('open-modal-warehouse')" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                        <button @click="$dispatch('open-modal-delete-confirm')" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                    </div>
                </td>
            </tr>
        </x-table>
    </x-card>

    <x-modal id="warehouse" title="Nuevo Almacén" size="md">
        <div x-data="warehouseForm()">
            <form id="warehouse-form" @submit.prevent="submitForm()">
                <div class="grid grid-cols-1 gap-4">
                    <x-input x-model="form.name" name="name" label="Nombre del Almacén" placeholder="Ej: Almacén Principal" />
                    <x-input x-model="form.address" name="address" label="Dirección" placeholder="Dirección completa" />
                    <x-input x-model="form.responsable" name="responsable" label="Responsable" placeholder="Nombre del responsable" />
                    <x-textarea x-model="form.observation" name="observation" label="Observación" placeholder="Notas adicionales..." rows="2" />
                </div>
            </form>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-warehouse')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" @click="submitWarehouse()">Guardar Almacén</x-btn>
        </x-slot:footer>
    </x-modal>

    <script>
    function warehouseForm() {
        return {
            form: { name: '', address: '', responsable: '', observation: '' },
            submitWarehouse() { 
                console.log('Almacén:', this.form); 
                $dispatch('close-modal-warehouse'); 
            }
        }
    }
    </script>
@endsection
