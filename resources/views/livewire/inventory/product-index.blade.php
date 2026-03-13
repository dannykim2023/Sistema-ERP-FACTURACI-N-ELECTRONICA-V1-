<div>
    @section('title', 'Productos')
    @section('page-header')
        <x-page-header title="Productos" description="Catálogo de productos y servicios (MVP Activo)">
            <x-slot:actions>
                <x-btn variant="outline" size="sm" icon="download">Exportar</x-btn>
                <x-btn variant="primary" size="sm" icon="plus" wire:click="openModal">Nuevo Producto</x-btn>
            </x-slot:actions>
        </x-page-header>
    @endsection

    <div>
        @if (session()->has('success'))
            <div class="mb-4">
                <x-alert type="success" :message="session('success')" dismissible />
            </div>
        @endif

        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <x-stat-card label="Total Registros" value="{{ $products->total() }}" icon="cube" color="primary" />
            <x-stat-card label="Categorías Configuradas" value="{{ count($categories) }}" icon="tag" color="info" />
            <x-stat-card label="Stock Bajo (< 10)" value="{{ \App\Models\Product::where('stock','<',10)->count() }}" icon="arrow-trending-down" color="warning" />
        </div>

        <x-card :padding="false">
            <div class="p-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 border-b border-surface-100">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar producto por nombre o Código/SKU..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-300 text-sm focus:ring-2 focus:ring-primary-500/30 focus:border-primary-400 outline-none transition-all">
                </div>
                <div class="flex items-center gap-2">
                    <select wire:model.live="category_filter" class="rounded-lg border border-surface-300 text-sm px-3 py-2.5 bg-white focus:ring-2 focus:ring-primary-500/30 outline-none cursor-pointer">
                        <option value="">Todas las categorías</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="overflow-x-auto relative min-h-[300px]">
                <div wire:loading class="absolute inset-0 bg-white/50 z-10 grid place-items-center">
                    <div class="w-6 h-6 border-2 border-primary-500 border-t-transparent rounded-full animate-spin"></div>
                </div>
                
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-surface-100 bg-surface-50/50">
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">Producto</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">Código/SKU</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">Categoría</th>
                            <th class="text-right px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">Precio Vta</th>
                            <th class="text-center px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">Stock</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">Estado</th>
                            <th class="text-right px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-50">
                        @forelse($products as $prod)
                            @php
                                $stockStatus = collect([
                                    'color' => $prod->stock <= 0 ? 'danger' : ($prod->stock < 10 ? 'warning' : 'success'),
                                    'label' => $prod->stock <= 0 ? 'Sin Stock' : ($prod->stock < 10 ? 'Bajo Stock' : 'En Stock')
                                ]);
                            @endphp
                            <tr class="hover:bg-surface-50/50 transition-colors group">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-surface-100 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                        <span class="font-medium text-surface-800">{{ $prod->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-surface-500 font-mono text-xs">{{ $prod->code }}</td>
                                <td class="px-5 py-3.5"><x-badge :text="$prod->category->name ?? 'Sin Categoría'" color="default" /></td>
                                <td class="px-5 py-3.5 text-right font-semibold text-surface-800">S/ {{ number_format($prod->price, 2) }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="font-semibold text-{{ $stockStatus['color'] }}-600">{{ $prod->stock }}</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-badge :text="$stockStatus['label']" :color="$stockStatus['color']" />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button wire:click="editProduct({{ $prod->id }})" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors cursor-pointer" title="Editar"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button>
                                        <button wire:confirm="¿Deseas eliminar permanentemente {{ $prod->name }}?" wire:click="deleteProduct({{ $prod->id }})" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500 transition-colors cursor-pointer" title="Eliminar"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-surface-500">
                                    No se encontraron productos o servicios en el inventario.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($products->hasPages())
            <div class="px-5 py-4 border-t border-surface-100">
                {{ $products->links() }}
            </div>
            @endif
        </x-card>
    </div>

    {{-- Modal Dinámico Livewire Product --}}
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-surface-900/40 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
        
        <!-- Contenedor del Modal -->
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl m-4 transform transition-all overflow-hidden flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-surface-100 flex items-center justify-between bg-surface-50">
                <h3 class="text-base font-semibold text-surface-800">{{ $productId ? 'Editar Producto/Servicio' : 'Nuevo Producto/Servicio' }}</h3>
                <button wire:click="closeModal" class="text-surface-400 hover:text-surface-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto">
                <form wire:submit.prevent="saveProduct" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Nombre del Producto <span class="text-red-400">*</span></label>
                        <input wire:model="name" type="text" class="w-full rounded-lg border border-surface-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/30" required>
                        @error('name') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Categoría</label>
                        <select wire:model="category_id" class="w-full rounded-lg border border-surface-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/30 bg-white">
                            <option value="">(Sin asignar)</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Código Único (SKU) <span class="text-red-400">*</span></label>
                        <input wire:model="code" type="text" class="w-full rounded-lg border border-surface-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/30" required>
                        @error('code') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Precio de Venta <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-surface-400">S/</span>
                            <input wire:model="price" type="number" step="0.01" class="w-full pl-8 pr-3 rounded-lg border border-surface-300 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/30" required>
                        </div>
                        @error('price') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Costo Unitario</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-surface-400">S/</span>
                            <input wire:model="cost" type="number" step="0.01" class="w-full pl-8 pr-3 rounded-lg border border-surface-300 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/30">
                        </div>
                        @error('cost') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Stock en Almacén <span class="text-red-400">*</span></label>
                        <input wire:model="stock" type="number" step="1" class="w-full rounded-lg border border-surface-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/30" required>
                        @error('stock') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                    </div>
                </form>
            </div>
            
            <div class="px-6 py-4 border-t border-surface-100 flex items-center justify-end gap-3 bg-surface-50">
                <x-btn variant="ghost" wire:click="closeModal">Cancelar</x-btn>
                <x-btn variant="primary" wire:click="saveProduct" wire:loading.attr="disabled">Guardar Producto</x-btn>
            </div>
        </div>
    </div>
    @endif
</div>
