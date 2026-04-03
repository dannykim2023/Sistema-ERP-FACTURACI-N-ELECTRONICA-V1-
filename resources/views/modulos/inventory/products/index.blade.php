@extends('layouts.app')

@section('title', 'Productos e Ítems')

@section('page-header')
    <x-page-header title="Inventario" description="Gestiona tus productos y servicios en un solo lugar">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-product')">Nuevo Ítem</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$unidades = [
    ['id' => 'NIU', 'name' => 'Unidades'],
    ['id' => 'KGM', 'name' => 'Kilogramos'],
    ['id' => 'ZZ', 'name' => 'Servicio'],
    ['id' => 'BX', 'name' => 'Caja'],
    ['id' => 'MTR', 'name' => 'Metros'],
];
@endphp

@section('content')
<div x-data="productModule()" 
     x-on:open-modal-product.window="initForm($event.detail)"
     x-on:confirm-delete.window="deleteItem()">

    {{-- Stats & Tab Bar --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-1 bg-surface-200/50 p-1 rounded-xl w-fit border border-surface-200">
            <button @click="switchTab('todos')"
                :class="currentTab === 'todos' ? 'bg-white shadow-sm text-primary-600 font-bold' : 'text-surface-500 hover:text-surface-700'"
                class="px-5 py-2 rounded-lg text-sm transition-all flex items-center gap-2 cursor-pointer">
                Todos
                <span class="bg-surface-100 text-surface-600 text-[10px] px-1.5 py-0.5 rounded-full font-bold">{{ $stats['todos'] }}</span>
            </button>
            <button @click="switchTab('producto')"
                :class="currentTab === 'producto' ? 'bg-white shadow-sm text-primary-600 font-bold' : 'text-surface-500 hover:text-surface-700'"
                class="px-5 py-2 rounded-lg text-sm transition-all flex items-center gap-2 cursor-pointer">
                Productos
                <span class="bg-surface-100 text-surface-600 text-[10px] px-1.5 py-0.5 rounded-full font-bold">{{ $stats['producto'] }}</span>
            </button>
            <button @click="switchTab('servicio')"
                :class="currentTab === 'servicio' ? 'bg-white shadow-sm text-primary-600 font-bold' : 'text-surface-500 hover:text-surface-700'"
                class="px-5 py-2 rounded-lg text-sm transition-all flex items-center gap-2 cursor-pointer">
                Servicios
                <span class="bg-surface-100 text-surface-600 text-[10px] px-1.5 py-0.5 rounded-full font-bold">{{ $stats['servicio'] }}</span>
            </button>
        </div>

        <div class="flex items-center gap-2">
            <div class="relative group">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400 group-focus-within:text-primary-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" x-model="search" @keyup.enter="performSearch()" placeholder="Buscar por SKU o nombre..." 
                       class="pl-10 pr-4 py-2 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none w-64 bg-white transition-all">
            </div>
            <select x-model="filterCategory" @change="performSearch()" class="rounded-xl border border-surface-200 px-3 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-primary-500/20">
                <option value="">Categoría: Todas</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Ítem'],
            ['label' => 'SKU'],
            ['label' => 'Categoría'],
            ['label' => 'Stock', 'class' => 'text-center'],
            ['label' => 'Precio (con IGV)', 'class' => 'text-right'],
            ['label' => 'Estado'],
            ['label' => 'Acciones', 'class' => 'w-28 text-right']
        ]" :paginator="$products">
            @foreach($products as $p)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl {{ $p->type === 'servicio' ? 'bg-indigo-50 text-indigo-500' : 'bg-primary-50 text-primary-500' }} flex items-center justify-center border border-current/10 font-bold text-xs">
                                @if($p->type === 'servicio')
                                    SER
                                @else
                                    PRO
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-bold text-surface-900 leading-tight mb-0.5">{{ $p->name }}</p>
                                <p class="text-[11px] text-surface-500 uppercase tracking-wider font-semibold">{{ $p->unit_type }} • {{ ucfirst($p->type) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-sm text-surface-500 font-mono">{{ $p->sku }}</td>
                    <td class="px-4 py-4 text-sm text-surface-600">
                        <span class="px-2 py-0.5 bg-surface-100 rounded text-xs">{{ $p->category?->name ?? 'Gral' }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        @if($p->type === 'producto')
                            <div class="flex flex-col items-center">
                                <span class="text-sm font-bold {{ $p->stock <= $p->min_stock ? 'text-red-600' : 'text-surface-900' }}">
                                    {{ number_format($p->stock, 0) }}
                                </span>
                                @if($p->stock <= $p->min_stock)
                                    <span class="text-[10px] text-red-400 font-bold uppercase">Bajo stock</span>
                                @endif
                            </div>
                        @else
                            <span class="text-surface-300">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-right">
                        <p class="text-sm font-bold text-surface-900">S/ {{ number_format($p->sale_price * (1 + ($p->igv / 100)), 2) }}</p>
                        <p class="text-[10px] text-surface-400">Base: S/ {{ number_format($p->sale_price, 2) }}</p>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <x-badge text="Activo" color="success" />
                    </td>
                    <td class="px-4 py-4 text-right">
                        <div class="flex items-center justify-end gap-1 transition-opacity">
                            <button @click="$dispatch('open-modal-product', { product: {{ json_encode($p) }} })" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-primary-600 transition-colors" title="Editar">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </button>
                            <button @click="confirmDelete({{ $p->id }})" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors" title="Eliminar">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>
    </x-card>

    {{-- MODAL GESTIÓN --}}
    <x-modal id="product" title="Gestión de Item" size="lg">
        <div>
            <!-- Header Tabs (Estilo Botones) -->
            <div class="grid grid-cols-2 gap-3 p-1 bg-surface-100 rounded-xl mb-8 border border-surface-200">
                <button type="button" @click="setTab('producto')"
                    :class="form.type === 'producto' ? 'bg-white shadow-sm text-primary-600' : 'text-surface-500 hover:text-surface-700'"
                    class="py-3 rounded-lg text-sm font-bold transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Nuevo Producto
                </button>
                <button type="button" @click="setTab('servicio')"
                    :class="form.type === 'servicio' ? 'bg-white shadow-sm text-indigo-600' : 'text-surface-500 hover:text-surface-700'"
                    class="py-3 rounded-lg text-sm font-bold transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Nuevo Servicio
                </button>
            </div>

            <form @submit.prevent="submitForm">
                <div class="space-y-6">
                    <!-- Sección según el tipo -->
                    <div x-show="form.type === 'producto'" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                             <x-input x-model="form.name" label="Nombre del Producto" placeholder="Ej. Laptops Dell Latitude" required />
                        </div>
                        <x-select x-model="form.warehouse_id" label="Almacén de Ubicación">
                            <option value="">Principal (Default)</option>
                            @foreach($warehouses as $w)
                                <option value="{{ $w->id }}">{{ $w->name }}</option>
                            @endforeach
                        </x-select>
                        <x-select x-model="form.unit_type" label="Unidad de Medida">
                            @foreach($unidades as $u)
                                <option value="{{ $u['id'] }}">{{ $u['name'] }}</option>
                            @endforeach
                        </x-select>
                        <x-input x-model="form.sku" label="Código Interno / SKU" placeholder="PD0001" />
                        <x-input x-model="form.stock" type="number" label="Cantidad Inicial" />
                        <x-input x-model="form.purchase_price" type="number" step="0.01" label="Costo de Compra (Promedio)" />
                    </div>

                    <div x-show="form.type === 'servicio'" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <x-input x-model="form.name" label="Nombre del Servicio" required />
                        </div>
                        <div class="md:col-span-2">
                            <x-input x-model="form.description" label="Descripción Detallada" placeholder="Describe brevemente el alcance del servicio..." />
                        </div>
                        <x-select x-model="form.unit_type" label="Unidad de Cobro">
                            <option value="ZZ">Servicio / Unidad</option>
                            <option value="HUR">Horas</option>
                            <option value="DAY">Días</option>
                        </x-select>
                        <x-input x-model="form.sku" label="Código Referencial" placeholder="SRV-001" />
                    </div>

                    <!-- Bloque de Precios Común -->
                    <div class="p-6 bg-primary-50/30 rounded-2xl border border-primary-100/50">
                        <h4 class="text-xs font-bold text-primary-700 uppercase tracking-widest mb-4">Configuración de Precios</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <x-input x-model="form.sale_price" @input="calculateTotal()" type="number" step="0.01" label="Precio Neto" />
                            <x-select x-model="form.igv" @change="calculateTotal()" label="Impuesto (IGV)">
                                <option value="18.00">18.00% (Gravado)</option>
                                <option value="10.00">10.00% (Especial)</option>
                                <option value="0.00">0.00% (Inafecto)</option>
                            </x-select>
                            <x-input x-model="form.total_price" @input="calculateBase()" type="number" step="0.01" label="Precio Venta Final" class="font-black text-primary-800" />
                        </div>
                        <p class="mt-3 text-[11px] text-surface-500 italic">Los precios se autocalculan al vuelo según el impuesto seleccionado.</p>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-surface-100">
                    <x-btn variant="outline" size="sm" type="button" @click="$dispatch('close-modal-product')">Cancelar</x-btn>
                    <x-btn variant="primary" size="sm" type="submit" x-bind:disabled="loading" x-bind:loading="loading">
                        <span x-text="isEdit ? 'Actualizar Información' : 'Crear Ítem Catálogo'"></span>
                    </x-btn>
                </div>
            </form>
        </div>
    </x-modal>
</div>

@push('scripts')
<script>
function productModule() {
    return {
        currentTab: '{{ $type ?: 'todos' }}',
        search: '{{ $search ?: '' }}',
        filterCategory: '',
        loading: false,
        isEdit: false,
        deleteId: null,
        form: { 
            id: null, type: 'producto', warehouse_id: '', sku: '', name: '', 
            description: '', category_id: '', unit_type: 'NIU', 
            purchase_price: 0, sale_price: 0, igv: 18.00, stock: 0, min_stock: 5, 
            total_price: 0 
        },
        performSearch() {
            const url = new URL(window.location.href);
            if (this.search) url.searchParams.set('search', this.search);
            else url.searchParams.delete('search');
            
            if (this.currentTab !== 'todos') url.searchParams.set('type', this.currentTab);
            else url.searchParams.delete('type');

            if (this.filterCategory) url.searchParams.set('category', this.filterCategory);
            else url.searchParams.delete('category');

            window.location.href = url.toString();
        },
        switchTab(tab) {
            this.currentTab = tab;
            this.performSearch();
        },
        setTab(type) {
            this.form.type = type;
            this.form.unit_type = type === 'servicio' ? 'ZZ' : 'NIU';
        },
        calculateTotal() {
            const base = parseFloat(this.form.sale_price) || 0;
            const tax = parseFloat(this.form.igv) || 0;
            this.form.total_price = (base * (1 + (tax / 100))).toFixed(2);
        },
        calculateBase() {
            const total = parseFloat(this.form.total_price) || 0;
            const tax = parseFloat(this.form.igv) || 0;
            this.form.sale_price = (total / (1 + (tax / 100))).toFixed(2);
        },
        initForm(data) {
            if (data && data.product) {
                const p = data.product;
                this.form = { ...p };
                this.form.sale_price = parseFloat(p.sale_price) || 0;
                this.form.igv = parseFloat(p.igv) || 18.00;
                this.calculateTotal();
                this.isEdit = true;
            } else {
                this.resetForm();
                this.isEdit = false;
            }
        },
        resetForm() {
            this.form = { 
                id: null, type: 'producto', warehouse_id: '', sku: '', name: '', 
                description: '', category_id: '', unit_type: 'NIU', 
                purchase_price: 0, sale_price: 0, igv: 18.00, stock: 0, min_stock: 5, 
                total_price: 0 
            };
        },
        confirmDelete(id) {
            this.deleteId = id;
            this.$dispatch('open-modal-delete-confirm');
        },
        async deleteItem() {
            if (!this.deleteId) return;
            try {
                const response = await fetch(`{{ url('products') }}/${this.deleteId}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                if (response.ok) window.location.reload();
            } catch (e) { console.error(e); }
        },
        async submitForm() {
            if (this.loading) return;
            this.loading = true;
            const url = this.isEdit ? `{{ url('products') }}/${this.form.id}` : '{{ route('inventory.products.store') }}';
            const method = this.isEdit ? 'PUT' : 'POST';
            try {
                const response = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify(this.form)
                });
                if (response.ok) window.location.reload();
                else {
                    const data = await response.json();
                    alert('Error: ' + (data.message || 'Error al guardar'));
                }
            } catch (e) { console.error(e); }
            finally { this.loading = false; }
        }
    }
}
</script>
@endpush
@endsection

