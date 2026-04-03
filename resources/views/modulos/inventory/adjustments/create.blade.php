@extends('layouts.app')

@section('title', 'Nuevo Ajuste de Inventario')

@section('page-header')
    <x-page-header title="Nuevo ajuste de inventario" description="Ajusta las cantidades de tus ítems inventariables registrando Incrementos o Disminuciones.">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('inventory.inventory-adjustments.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<div x-data="adjustmentForm()" class="max-w-full mx-auto space-y-6">
    
    {{-- Bloque 1: Configuración Estilo Cotización --}}
    <div class="bg-white rounded-xl shadow-sm border border-surface-200 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="text-xs font-medium text-surface-500 uppercase">Tipo de Documento</span>
                <div class="flex rounded-lg overflow-hidden border border-surface-300 shadow-sm">
                    <button type="button" class="bg-primary-500 text-white px-6 py-2 text-sm font-medium">Ajuste de Stock</button>
                    <button type="button" class="bg-white text-surface-600 hover:bg-surface-50 px-6 py-2 text-sm font-medium border-l border-surface-300">Inventario</button>
                </div>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <select x-model="header.warehouse_id" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white outline-none focus:ring-1 focus:ring-primary-500">
                    <option value="">-- Almacén --</option>
                    @foreach($warehouses as $w)
                        <option value="{{ $w->id }}">{{ $w->name }}</option>
                    @endforeach
                </select>
                <input type="date" x-model="header.date" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white outline-none focus:ring-1 focus:ring-primary-500">
                <select x-model="header.numeration" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white font-bold outline-none focus:ring-1 focus:ring-primary-500">
                    <option value="Principal">Principal (AJ)</option>
                </select>
                <input type="text" value="Soles (S/)" readonly class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-surface-50 text-surface-400 cursor-not-allowed">
            </div>
        </div>
    </div>

    {{-- Bloque 2: Detalle (Card Única) --}}
    <div class="bg-white rounded-xl shadow-sm border border-surface-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-surface-100">
            <div class="flex justify-between items-start">
                <div class="flex gap-4">
                    <div class="w-14 h-14 bg-primary-600 rounded-lg flex items-center justify-center text-white font-bold text-xl uppercase tracking-tighter shadow-sm">AI</div>
                    <div>
                        <h2 class="font-bold text-surface-800 text-lg uppercase tracking-tight">{{ config('app.name', 'AGENCIA DN') }}</h2>
                        <p class="text-sm text-surface-500">RUC: {{ config('app.ruc', '10733588121') }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-surface-500 uppercase mb-2 font-bold tracking-widest">Ajuste de Stock</p>
                    <div class="flex items-center justify-end gap-2">
                        <span class="text-surface-400 font-medium">AJ-</span>
                        <input type="text" :value="header.number.split('-')[1] || '00001'" readonly 
                            class="w-32 text-right border-2 bg-surface-50 border-surface-200 rounded-lg px-3 py-2 text-xl font-bold text-surface-400 cursor-not-allowed outline-none">
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto min-h-[300px]">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-surface-50 text-[11px] uppercase tracking-wider text-surface-500 border-b border-surface-200">
                        <th class="text-left p-4 font-semibold w-12">#</th>
                        <th class="text-left p-4 font-semibold w-64">Producto / Ítem</th>
                        <th class="text-left p-4 font-semibold">Descripción / Motivo</th>
                        <th class="text-center p-4 font-semibold w-24">Stock Act.</th>
                        <th class="text-center p-4 font-semibold w-40">Tipo Ajuste</th>
                        <th class="text-center p-4 font-semibold w-20">Cant.</th>
                        <th class="text-right p-4 font-semibold w-32">P. Unitario</th>
                        <th class="text-center p-4 font-semibold w-20 font-bold">Final</th>
                        <th class="text-right p-4 font-semibold w-32">Total</th>
                        <th class="w-10"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100">
                    <template x-for="(item, index) in items" :key="index">
                        <tr class="hover:bg-surface-50/40 group transition-colors">
                            <td class="p-3 text-center text-surface-400 text-xs font-mono" x-text="index + 1"></td>
                            <td class="p-2">
                                <div class="relative">
                                    <select x-model="item.product_id" @change="onProductChange(index)" 
                                        class="w-full bg-white border border-surface-200 rounded-lg text-sm px-3 py-2.5 outline-none focus:ring-1 focus:ring-primary-400 font-bold text-surface-800 transition-all appearance-none cursor-pointer">
                                        <option value="">-- Buscar --</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->id }}" data-stock="{{ $p->stock ?? 0 }}" data-price="{{ $p->purchase_price ?? 0 }}">{{ $p->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-surface-400">
                                        <x-icon name="chevron-down" class="w-4 h-4" />
                                    </div>
                                </div>
                            </td>
                            <td class="p-2">
                                <textarea x-model="item.reason" placeholder="Notas adicionales..." rows="1" 
                                    class="w-full bg-transparent border-transparent hover:border-surface-200 focus:border-primary-300 focus:bg-white rounded-lg text-sm px-3 py-2 outline-none text-surface-600 italic transition-all resize-none overflow-hidden"
                                    @input="$el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px'"></textarea>
                            </td>
                            <td class="p-2 text-center text-surface-500 font-medium" x-text="numberFormat(item.current_stock)"></td>
                            <td class="p-2">
                                <select x-model="item.type" 
                                    class="w-full bg-white border border-surface-200 rounded-lg text-xs font-bold px-3 py-2.5 outline-none focus:ring-1 focus:ring-primary-400">
                                    <option value="ingreso">Incremento (+)</option>
                                    <option value="salida">Disminución (-)</option>
                                </select>
                            </td>
                            <td class="p-2">
                                <input type="number" x-model.number="item.quantity" min="0" step="0.01" 
                                    class="w-full text-center bg-white border border-surface-200 rounded-lg text-sm px-2 py-2.5 font-bold outline-none focus:ring-1 focus:ring-primary-400">
                            </td>
                            <td class="p-2 text-right">
                                <div class="relative">
                                    <span class="absolute left-2 top-1/2 -translate-y-1/2 text-surface-400 text-[10px] font-bold">S/</span>
                                    <input type="number" x-model.number="item.cost" step="0.01" min="0" 
                                        class="w-full text-right bg-white border border-surface-200 rounded-lg text-sm pl-6 pr-2 py-2.5 font-semibold outline-none focus:ring-1 focus:ring-primary-400">
                                </div>
                            </td>
                            <td class="p-2 text-center">
                                <span class="text-sm font-bold" :class="calculateFinalStock(item) < 0 ? 'text-danger-600' : 'text-primary-600'" 
                                    x-text="numberFormat(calculateFinalStock(item))"></span>
                            </td>
                            <td class="p-3 text-right font-bold text-surface-800 text-sm">
                                <span x-text="'S/ ' + numberFormat(item.quantity * item.cost)"></span>
                            </td>
                            <td class="p-2 text-center">
                                <button @click="removeItem(index)" type="button" class="text-surface-300 hover:text-red-500 transition-colors">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-surface-100 flex items-center gap-4">
            <button @click="addItem()" type="button" class="flex items-center gap-2 text-primary-600 hover:text-primary-700 font-medium text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Agregar línea
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 border-t border-surface-100">
            <div class="lg:col-span-2 p-6 border-b lg:border-b-0 lg:border-r border-surface-100 bg-surface-50/10">
                <h3 class="text-sm font-medium text-surface-700 mb-4">Notas Internas</h3>
                <textarea x-model="header.observation" rows="3" placeholder="Descripción adicional..." 
                    class="w-full rounded-lg border border-surface-200 text-sm px-4 py-3 resize-none bg-white"></textarea>
            </div>
            
            <div class="p-6">
                <h3 class="text-sm font-medium text-surface-700 mb-4">Resumen</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">Subtotal Ajustado</span>
                        <span class="text-surface-700 font-medium">S/ <span x-text="totalAdjusted().toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-surface-200">
                        <span class="font-medium text-surface-700 uppercase text-xs tracking-widest">Total Ajuste</span>
                        <span class="text-2xl font-bold text-primary-600">S/ <span x-text="totalAdjusted().toFixed(2)"></span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bloque 3: Acciones (ESTILO INVOICE-FORM) --}}
    <div class="px-6 py-8 bg-surface-50/50 border-t border-surface-100 flex justify-end gap-3 font-semibold">
        <a href="{{ route('inventory.inventory-adjustments.index') }}" 
            class="px-6 py-3 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm transition-colors bg-white">
            Cancelar
        </a>
        <button type="button" class="px-6 py-3 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm transition-colors bg-white">
            Vista previa
        </button>
        <button @click="submitForm()" :disabled="loading" 
            class="px-8 py-3 bg-success-500 hover:bg-success-600 text-white font-medium rounded-lg text-sm flex items-center gap-2 shadow-lg shadow-success-500/20 transition-all">
            <template x-if="!loading">
                <div class="flex items-center gap-2">
                    <x-icon name="check-circle" class="w-5 h-5" />
                    <span>Guardar Ajuste</span>
                </div>
            </template>
            <template x-if="loading">
                <div class="flex items-center gap-2 font-bold">
                    <x-icon name="arrow-path" class="w-5 h-5 animate-spin" />
                    <span>Guardando...</span>
                </div>
            </template>
        </button>
    </div>
</div>

@push('scripts')
<script>
function adjustmentForm() {
    return {
        loading: false,
        header: {
            warehouse_id: '',
            date: new Date().toISOString().split('T')[0],
            number: '{{ $nextAdjustmentNumber }}',
            numeration: 'Principal',
            observation: ''
        },
        items: [
            { product_id: '', current_stock: 0, type: 'ingreso', quantity: 0, cost: 0.00, reason: '' }
        ],
        addItem() {
            this.items.push({ product_id: '', current_stock: 0, type: 'ingreso', quantity: 0, cost: 0.00, reason: '' });
        },
        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            } else {
                this.items[0] = { product_id: '', current_stock: 0, type: 'ingreso', quantity: 0, cost: 0.00, reason: '' };
            }
        },
        onProductChange(index) {
            const select = event.target;
            const option = select.options[select.selectedIndex];
            if (!option.value) {
                this.items[index].current_stock = 0;
                this.items[index].cost = 0;
                return;
            }
            this.items[index].current_stock = parseFloat(option.dataset.stock) || 0;
            this.items[index].cost = parseFloat(option.dataset.price) || 0;
        },
        calculateFinalStock(item) {
            const current = parseFloat(item.current_stock) || 0;
            const qty = parseFloat(item.quantity) || 0;
            if (item.type === 'ingreso') return (current + qty);
            return (current - qty);
        },
        totalAdjusted() {
            return this.items.reduce((sum, item) => sum + (parseFloat(item.quantity) * parseFloat(item.cost) || 0), 0);
        },
        numberFormat(val) {
            return parseFloat(val).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
        async submitForm() {
            if (!this.header.warehouse_id) {
                this.$dispatch('notify', { message: 'Debe seleccionar un almacén', type: 'error' });
                return;
            }
            if (this.items.some(i => !i.product_id || i.quantity <= 0)) {
                this.$dispatch('notify', { message: 'Complete los campos de productos y cantidades', type: 'error' });
                return;
            }

            this.loading = true;
            try {
                const response = await fetch('{{ route('inventory.inventory-adjustments.store') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({ ...this.header, items: this.items })
                });

                if (response.ok) {
                    this.$dispatch('notify', { message: 'Ajuste procesado con éxito', type: 'success' });
                    setTimeout(() => window.location.href = '{{ route('inventory.inventory-adjustments.index') }}', 1000);
                } else {
                    const data = await response.json();
                    alert(data.message || 'Error al guardar el ajuste.');
                }
            } catch (e) { console.error(e); alert('Error de conexión.'); }
            finally { this.loading = false; }
        }
    }
}
</script>
@endpush
@endsection
