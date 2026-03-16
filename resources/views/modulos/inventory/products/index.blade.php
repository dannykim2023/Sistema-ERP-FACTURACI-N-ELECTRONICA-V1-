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
            ['label' => '', 'class' => 'w-24']
        ]">
            @foreach($products as $p)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5">
                        <x-badge :text="ucfirst($p->type ?? 'producto')" :color="($p->type ?? 'product') === 'product' ? 'primary' : 'warning'" />
                    </td>
                    <td class="px-4 py-3.5 font-mono text-sm text-surface-600">{{ $p->sku }}</td>
                    <td class="px-4 py-3.5">
                        <div>
                            <p class="font-medium text-surface-800">{{ $p->name }}</p>
                            @if($p->description)
                                <p class="text-xs text-surface-400">{{ Str::limit($p->description, 40) }}</p>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $p->category ?: '-' }}</td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $p->unit_type ?: '-' }}</td>
                    <td class="px-4 py-3.5 text-right">
                        <span class="{{ ($p->stock ?? 0) <= ($p->min_stock ?? 0) ? 'text-danger-600 font-bold' : 'text-surface-800' }}">
                            {{ number_format($p->stock ?? 0, 0) }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right text-surface-600 font-bold">S/ {{ number_format($p->sale_price, 2) }}</td>
                    <td class="px-4 py-3.5">
                        <x-badge text="Activo" color="success" />
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button @click="$dispatch('open-modal-product', { product: {{ json_encode($p) }} })" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors cursor-pointer" title="Editar">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </button>
                            <form action="{{ route('inventory.products.destroy', $p) }}" method="POST" onsubmit="return confirm('¿Seguro?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500 transition-colors cursor-pointer" title="Eliminar">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </form>
                        </div>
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
                    <x-select x-model="form.unit_type" name="unit_type" label="Unidad de Medida">
                        <option value="UND">Unidad</option>
                        <option value="KG">Kilogramo</option>
                        <option value="LT">Litro</option>
                        <option value="MT">Metro</option>
                        <option value="CAJ">Caja</option>
                    </x-select>
                    <div class="md:col-span-2">
                        <x-input x-model="form.name" name="name" label="Nombre" placeholder="Nombre completo" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-surface-700 mb-2">Descripción</label>
                        <textarea x-model="form.description" class="w-full rounded-lg border border-surface-200 text-sm px-4 py-2 focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" rows="2"></textarea>
                    </div>
                    <x-select x-model="form.category" name="category" label="Categoría">
                        <option value="">Seleccionar</option>
                        @foreach($categorias as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </x-select>
                    <x-input x-model="form.min_stock" name="min_stock" label="Stock Mínimo" type="number" />
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4 text-sm font-medium">
                    <x-input x-model="form.purchase_price" name="purchase_price" label="Precio de Compra" type="number" step="0.01" />
                    <x-input x-model="form.sale_price" name="sale_price" label="Precio de Venta" type="number" step="0.01" />
                    <template x-if="form.type === 'product'">
                        <x-input x-model="form.stock" name="stock" label="Stock Actual" type="number" />
                    </template>
                </div>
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
            form: { 
                id: null,
                type: 'product', 
                sku: '', 
                name: '', 
                description: '',
                category: '', 
                unit_type: 'UND', 
                purchase_price: '', 
                sale_price: '', 
                stock: '', 
                min_stock: '5' 
            },
            isEdit: false,
            init() {
                window.addEventListener('open-modal-product', (e) => {
                    if (e.detail && e.detail.product) {
                        this.form = { ...e.detail.product };
                        this.isEdit = true;
                    } else {
                        this.form = { id: null, type: 'product', sku: '', name: '', description: '', category: '', unit_type: 'UND', purchase_price: '', sale_price: '', stock: '', min_stock: '5' };
                        this.isEdit = false;
                    }
                });
            },
            async submitForm() {
                const url = this.isEdit ? `/products/${this.form.id}` : '/products';
                const method = this.isEdit ? 'PUT' : 'POST';
                
                try {
                    const response = await fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.form)
                    });

                    if (response.ok) {
                        window.location.reload();
                    } else {
                        const error = await response.json();
                        alert('Error: ' + (error.message || 'No se pudo guardar'));
                    }
                } catch (e) {
                    console.error(e);
                    alert('Error técnico: ' + e.message);
                }
            }
        }
    }
    </script>
@endsection
