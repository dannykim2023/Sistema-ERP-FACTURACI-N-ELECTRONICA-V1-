@extends('layouts.app')

@section('title', 'Categorías')

@section('page-header')
    <x-page-header title="Categorías" description="Gestiona las categorías de productos">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-category')">Nueva Categoría</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$categorias = collect([
    (object)['id' => 1, 'code' => 'CAT-001', 'name' => 'Electrónicos', 'description' => 'Productos electrónicos y tecnológicos', 'products' => 45, 'state' => 1],
    (object)['id' => 2, 'code' => 'CAT-002', 'name' => 'Cables y Conectores', 'description' => 'Cables HDMI, USB, redes', 'products' => 28, 'state' => 1],
    (object)['id' => 3, 'code' => 'CAT-003', 'name' => 'Accesorios', 'description' => 'Mouse, teclados, audífonos', 'products' => 62, 'state' => 1],
    (object)['id' => 4, 'code' => 'CAT-004', 'name' => 'Repuestos', 'description' => 'Repuestos para laptops y PCs', 'products' => 15, 'state' => 0],
]);
@endphp

@section('content')
    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <div class="relative max-w-md">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" placeholder="Buscar categoría..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
        </div>
        <x-table :headers="[
            ['label' => 'Código'],
            ['label' => 'Nombre'],
            ['label' => 'Descripción'],
            ['label' => 'Productos'],
            ['label' => 'Estado'],
            ['label' => '', 'class' => 'w-20']
        ]">
            @foreach($categorias as $c)
                <tr class="hover:bg-surface-50/50">
                    <td class="px-4 py-3.5 font-mono text-sm text-surface-600">{{ $c->code }}</td>
                    <td class="px-4 py-3.5 font-medium text-surface-800">{{ $c->name }}</td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $c->description }}</td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $c->products }}</td>
                    <td class="px-4 py-3.5">
                        @if($c->state == 1)
                            <x-badge text="Activo" color="success" />
                        @else
                            <x-badge text="Inactivo" color="danger" />
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                            <button @click="$dispatch('open-modal-category')" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500" title="Editar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </button>
                            <button @click="$dispatch('open-modal-delete-confirm')" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500" title="Eliminar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>
    </x-card>

    <x-modal id="category" title="Nueva Categoría" size="md">
        <div x-data="categoryForm()">
            <form id="category-form" @submit.prevent="submitForm()">
                <div class="space-y-4">
                    <x-input x-model="form.code" name="code" label="Código" placeholder="Código de categoría" />
                    <x-input x-model="form.name" name="name" label="Nombre" placeholder="Nombre de la categoría" />
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Descripción</label>
                        <textarea x-model="form.description" rows="2" placeholder="Descripción de la categoría" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none"></textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input x-model="form.state" type="checkbox" id="category-state" class="rounded border-surface-300 text-primary-500">
                        <label for="category-state" class="text-sm text-surface-700">Categoría activa</label>
                    </div>
                </div>
            </form>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-category')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" @click="submitForm()">Guardar Categoría</x-btn>
        </x-slot:footer>
    </x-modal>

    <script>
    function categoryForm() {
        return {
            form: { code: '', name: '', description: '', state: true },
            submitForm() { console.log('Categoría:', this.form); $dispatch('close-modal-category'); }
        }
    }
    </script>
@endsection
