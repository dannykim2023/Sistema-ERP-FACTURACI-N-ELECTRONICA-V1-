@extends('layouts.app')

@section('title', 'Productos')

@section('page-header')
    <x-page-header title="Productos" description="Gestiona tu inventario de productos">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-product')">Nuevo Producto</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$productos = collect([
    (object)['id' => 1, 'type' => 'product', 'sku' => 'PROD-001', 'barcode' => '7891234567890', 'name' => 'Laptop Dell Inspiron 15', 'category' => 'Electrónicos', 'unit' => 'UND', 'stock' => 15, 'min_stock' => 5, 'price' => 2500.00, 'cost' => 1800.00, 'state' => 1],
    (object)['id' => 2, 'type' => 'product', 'sku' => 'PROD-002', 'barcode' => '7891234567891', 'name' => 'Mouse Inalámbrico', 'category' => 'Electrónicos', 'unit' => 'UND', 'stock' => 45, 'min_stock' => 10, 'price' => 89.00, 'cost' => 45.00, 'state' => 1],
    (object)['id' => 3, 'type' => 'product', 'sku' => 'PROD-003', 'barcode' => '7891234567892', 'name' => 'Teclado Mecánico', 'category' => 'Electrónicos', 'unit' => 'UND', 'stock' => 8, 'min_stock' => 10, 'price' => 350.00, 'cost' => 180.00, 'state' => 1],
    (object)['id' => 4, 'type' => 'product', 'sku' => 'PROD-004', 'barcode' => '7891234567893', 'name' => 'Cable HDMI 2m', 'category' => 'Cables', 'unit' => 'UND', 'stock' => 120, 'min_stock' => 20, 'price' => 45.00, 'cost' => 20.00, 'state' => 1],
    (object)['id' => 5, 'type' => 'service', 'sku' => 'SERV-001', 'barcode' => '', 'name' => 'Servicio de Instalación', 'category' => 'Servicios', 'unit' => 'UND', 'stock' => 0, 'min_stock' => 0, 'price' => 150.00, 'cost' => 50.00, 'state' => 1],
    (object)['id' => 6, 'type' => 'service', 'sku' => 'SERV-002', 'barcode' => '', 'name' => 'Mantenimiento de Equipos', 'category' => 'Servicios', 'unit' => 'UND', 'stock' => 0, 'min_stock' => 0, 'price' => 200.00, 'cost' => 80.00, 'state' => 1],
]);
$categorias = ['Electrónicos', 'Cables', 'Accesorios', 'Repuestos', 'Servicios'];
$unidades = ['UND', 'KG', 'LT', 'MT', 'CAJ', 'PAQ'];
@endphp

@section('content')
    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <input type="text" placeholder="Buscar producto..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <x-select name="filter_type" class="w-36">
                    <option value="">Todos los tipos</option>
                    <option value="product">Productos</option>
                    <option value="service">Servicios</option>
                </x-select>
                <select name="filter_category" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                    <option value="">Todas las categorías</option>
                    @foreach($categorias as $c)
                        <option value="{{ $c }}">{{ $c }}</option>
                    @endforeach
                </select>
                <x-select name="filter_status" class="w-36">
                    <option value="">Todos los estados</option>
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </x-select>
            </div>
        </div>
        <x-table :headers="[
            ['label' => 'Tipo'],
            ['label' => 'Código'],
            ['label' => 'Producto'],
            ['label' => 'Categoría'],
            ['label' => 'Und'],
            ['label' => 'Stock', 'class' => 'text-right'],
            ['label' => 'P. Venta', 'class' => 'text-right'],
            ['label' => 'Estado'],
            ['label' => '', 'class' => 'w-20']
        ]">
            @foreach($productos as $p)
                <tr class="hover:bg-surface-50/50">
                    <td class="px-4 py-3.5">
                        @if($p->type === 'product')
                            <x-badge text="Producto" color="primary" />
                        @else
                            <x-badge text="Servicio" color="warning" />
                        @endif
                    </td>
                    <td class="px-4 py-3.5 font-mono text-sm text-surface-600">{{ $p->sku }}</td>
                    <td class="px-4 py-3.5">
                        <div>
                            <p class="font-medium text-surface-800">{{ $p->name }}</p>
                            <p class="text-xs text-surface-400">{{ $p->barcode }}</p>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $p->category }}</td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $p->unit }}</td>
                    <td class="px-4 py-3.5 text-right">
                        <span class="{{ $p->stock <= $p->min_stock ? 'text-danger-600 font-medium' : 'text-surface-800' }}">{{ $p->stock }}</span>
                    </td>
                    <td class="px-4 py-3.5 text-right text-surface-600">S/ {{ number_format($p->price, 2) }}</td>
                    <td class="px-4 py-3.5">
                        <x-badge text="Activo" color="success" />
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                        </button>
                    </td>
                </tr>
            @endforeach
        </x-table>
    </x-card>

    <x-modal id="product" title="Nuevo Producto" size="lg">
        <div x-data="productForm()">
            <form id="product-form" @submit.prevent="submitForm()">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-surface-700 mb-2">Tipo</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" x-model="form.type" name="type" value="product" class="text-primary-500 focus:ring-primary-500">
                            <span class="text-sm text-surface-700">Producto</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" x-model="form.type" name="type" value="service" class="text-primary-500 focus:ring-primary-500">
                            <span class="text-sm text-surface-700">Servicio</span>
                        </label>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input x-model="form.sku" name="sku" label="Código SKU" placeholder="Código interno" />
                    <template x-if="form.type === 'product'">
                        <x-input x-model="form.barcode" name="barcode" label="Código de Barras" placeholder="Código de barras" />
                    </template>
                    <div class="md:col-span-2">
                        <x-input x-model="form.name" name="name" label="Nombre" placeholder="Nombre completo" />
                    </div>
                    <x-select x-model="form.category" name="category" label="Categoría">
                        <option value="">Seleccionar</option>
                        @foreach($categorias as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </x-select>
                    <template x-if="form.type === 'product'">
                        <x-select x-model="form.unit" name="unit" label="Unidad de Medida">
                            <option value="UND">Unidad</option>
                            <option value="KG">Kilogramo</option>
                            <option value="LT">Litro</option>
                            <option value="MT">Metro</option>
                            <option value="CAJ">Caja</option>
                        </x-select>
                    </template>
                </div>
                <template x-if="form.type === 'product'">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                        <x-input x-model="form.cost" name="cost" label="Precio de Costo" type="number" step="0.01" placeholder="0.00" />
                        <x-input x-model="form.price" name="price" label="Precio de Venta" type="number" step="0.01" placeholder="0.00" />
                        <x-input x-model="form.stock" name="stock" label="Stock Inicial" type="number" placeholder="0" />
                    </div>
                </template>
                <template x-if="form.type === 'service'">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <x-input x-model="form.cost" name="cost" label="Costo del Servicio" type="number" step="0.01" placeholder="0.00" />
                        <x-input x-model="form.price" name="price" label="Precio de Venta" type="number" step="0.01" placeholder="0.00" />
                    </div>
                </template>
            </form>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-product')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" @click="submitForm()">Guardar</x-btn>
        </x-slot:footer>
    </x-modal>

    <script>
    function productForm() {
        return {
            form: { type: 'product', sku: '', barcode: '', name: '', category: '', unit: 'UND', cost: '', price: '', stock: '' },
            submitForm() { 
                console.log('Producto:', this.form); 
                $dispatch('close-modal-product'); 
            }
        }
    }
    </script>
@endsection
