@props([
    'type' => 'factura',
    'title' => 'Nuevo Comprobante',
    'route' => '',
    'showTypeToggle' => true,
    'mode' => 'sales',
])

@php
    $allTypes = [
        'factura' => 'Factura',
        'boleta' => 'Boleta',
        'cotizacion' => 'Cotización',
        'notaventa' => 'Nota de Venta',
        'notacredito' => 'Nota de Crédito'
    ];
    
    if (in_array($type, ['cotizacion', 'notaventa', 'notacredito'])) {
        $documentTypes = [$type => $allTypes[$type] ?? ucfirst($type)];
    } else {
        $documentTypes = ['factura' => 'Factura', 'boleta' => 'Boleta'];
    }

    $showPayments = in_array($type, ['factura', 'boleta']) && !in_array($mode, ['purchases']);
    $isPurchase = $mode === 'purchases';
@endphp

@push('scripts')
<script>
function invoiceForm() {
    return {
        documentType: '{{ $type }}',
        mode: '{{ $mode }}',
        operationType: '{{ $isPurchase ? 'compras' : 'ventas' }}',
        currency: 'PEN',
        warehouse: 'principal',
        priceList: 'general',
        seller: '',
        clientSearch: '',
        client: null,
        supplierSearch: '',
        supplier: null,
        issueDate: '{{ date('Y-m-d') }}',
        dueDate: '{{ date('Y-m-d') }}',
        paymentCondition: 'contado',
        items: [
            { id: 1, product_id: '', reference: '', name: '', price: 0, discount: 0, tax: 18, qty: 1 }
        ],
        notes: '',
        terms: '',
        payments: [],
        showPaymentModal: false,
        newPayment: { method: 'efectivo', amount: 0, reference: '' },

        get isPurchase() {
            return this.mode === 'purchases';
        },

        get entityLabel() {
            return this.isPurchase ? 'Proveedor' : 'Cliente';
        },
        get entitySearchPlaceholder() {
            return this.isPurchase ? 'Buscar proveedor...' : 'Buscar cliente...';
        },
        get entityButtonLabel() {
            return this.isPurchase ? '+ Nuevo Proveedor' : '+ Nuevo Cliente';
        },

        get subtotal() {
            return this.items.reduce((sum, item) => sum + (item.qty * item.price), 0);
        },
        get totalDiscount() {
            return this.items.reduce((sum, item) => sum + (item.qty * item.price * (item.discount / 100)), 0);
        },
        get totalTax() {
            return (this.subtotal - this.totalDiscount) * 0.18;
        },
        get total() {
            return (this.subtotal - this.totalDiscount) + this.totalTax;
        },
        get totalPaid() {
            return this.payments.reduce((sum, p) => sum + parseFloat(p.amount || 0), 0);
        },
        get balance() {
            return this.total - this.totalPaid;
        },

        addItem() {
            this.items.push({ id: Date.now(), product_id: '', reference: '', name: '', price: 0, discount: 0, tax: 18, qty: 1 });
        },
        removeItem(index) {
            this.items.splice(index, 1);
            if (this.items.length === 0) this.addItem();
        },
        openPaymentModal() {
            this.newPayment = { method: 'efectivo', amount: this.balance, reference: '' };
            this.showPaymentModal = true;
        },
        closePaymentModal() {
            this.showPaymentModal = false;
        },
        addPayment() {
            if (this.newPayment.amount > 0) {
                this.payments.push({...this.newPayment});
                this.newPayment = { method: 'efectivo', amount: 0, reference: '' };
            }
            this.showPaymentModal = false;
        },
        removePayment(index) {
            this.payments.splice(index, 1);
        },
        getSeriePrefix() {
            const prefixes = {
                'factura': 'F001-',
                'boleta': 'B001-',
                'cotizacion': 'COT-',
                'notaventa': 'NV-',
                'notacredito': 'NC01-'
            };
            return prefixes[this.documentType] || 'DOC-';
        },

        submit() {
            alert('Vista de demostración');
        }
    }
}
</script>
@endpush

<div x-data="invoiceForm()" class="max-w-full space-y-6">
    
    {{-- Bloque 1: Configuración --}}
    <div class="bg-white rounded-xl shadow-sm border border-surface-200 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            @if($showTypeToggle)
            <div class="flex items-center gap-4">
                <span class="text-xs font-medium text-surface-500 uppercase">Tipo de Documento</span>
                <div class="flex rounded-lg overflow-hidden border border-surface-300 shadow-sm">
                    @foreach($documentTypes as $key => $label)
                    <button type="button" @click="documentType = '{{ $key }}'" 
                        :class="documentType === '{{ $key }}' ? 'bg-primary-500 text-white' : 'bg-white text-surface-600 hover:bg-surface-50'"
                        class="px-6 py-2 text-sm font-medium transition-colors {{ !$loop->first ? 'border-l border-surface-300' : '' }}">{{ $label }}</button>
                    @endforeach
                </div>
            </div>
            @else
            <div class="flex items-center gap-4">
                <span class="text-xs font-medium text-surface-500 uppercase">{{ $documentTypes[$type] ?? ucfirst($type) }}</span>
            </div>
            @endif
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
                <select x-model="operationType" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white">
                    <option value="ventas">Operación</option>
                </select>
                <select x-model="currency" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white">
                    <option value="PEN">Soles (S/)</option>
                    <option value="USD">Dólares ($)</option>
                </select>
                <select x-model="warehouse" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white">
                    <option value="principal">Almacén</option>
                </select>
                <select x-model="priceList" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white">
                    <option value="general">Precios</option>
                </select>
                <select x-model="seller" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white">
                    <option value="">Vendedor</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Bloque 2: Comprobante + Totales + Observaciones --}}
    <div class="bg-white rounded-xl shadow-sm border border-surface-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-surface-100">
            <div class="flex justify-between items-start">
                <div class="flex gap-4">
                    <div class="w-14 h-14 bg-primary-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">AD</div>
                    <div>
                        <h2 class="font-bold text-surface-800 text-lg">AGENCIA DN</h2>
                        <p class="text-sm text-surface-500">RUC: 10733588121</p>
                        <p class="text-xs text-surface-400">Sancho Osco Lorenzo Daniel</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs text-surface-500 uppercase mb-2" x-text="documentType.charAt(0).toUpperCase() + documentType.slice(1)"></p>
                    <div class="flex items-center justify-end gap-2">
                        <span class="text-surface-400 font-medium" x-text="getSeriePrefix()"></span>
                        <input type="text" value="0001" class="w-20 text-right border-2 border-primary-300 rounded-lg px-3 py-2 text-xl font-bold text-primary-600 bg-primary-50">
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-5 border-b border-surface-100">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-2" x-text="entityLabel"></label>
                    <div class="flex gap-2">
                        <input type="text" x-model="isPurchase ? supplierSearch : clientSearch" :placeholder="entitySearchPlaceholder" class="flex-1 rounded-lg border border-surface-200 text-sm px-4 py-2.5">
                        <button class="px-4 py-2.5 bg-primary-500 text-white rounded-lg text-sm font-medium hover:bg-primary-600" x-text="entityButtonLabel"></button>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-2">Fecha Emisión</label>
                        <input type="date" x-model="issueDate" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-2">Forma de Pago</label>
                        <select x-model="paymentCondition" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2.5">
                            <option value="contado">Contado</option>
                            <option value="credito">Crédito</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-2">Vencimiento</label>
                        <input type="date" x-model="dueDate" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2.5">
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-surface-50 text-xs text-surface-500 border-b border-surface-200">
                        <th class="text-left p-4 font-medium w-10">#</th>
                        <th class="text-left p-4 font-medium w-48">Item</th>
                        <th class="text-left p-4 font-medium w-24">Referencia</th>
                        <th class="text-left p-4 font-medium w-28">Precio</th>
                        <th class="text-right p-4 font-medium w-20">Desc %</th>
                        <th class="text-right p-4 font-medium w-24">Impuesto</th>
                        <th class="text-left p-4 font-medium">Descripción</th>
                        <th class="text-center p-4 font-medium w-24">Cantidad</th>
                        <th class="text-right p-4 font-medium w-28">Total</th>
                        <th class="p-4 w-10"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100">
                    <template x-for="(item, index) in items" :key="item.id">
                        <tr class="hover:bg-surface-50/50">
                            <td class="p-3 text-center text-surface-400 text-xs" x-text="index + 1"></td>
                            <td class="p-2">
                                <select x-model="item.product_id" class="w-full rounded border border-transparent hover:border-surface-300 focus:border-primary-400 bg-transparent text-sm px-2 py-2 outline-none">
                                    <option value="">Seleccionar...</option>
                                    <option value="1">Producto A</option>
                                    <option value="2">Producto B</option>
                                    <option value="3">Producto C</option>
                                </select>
                            </td>
                            <td class="p-2">
                                <input type="text" x-model="item.reference" placeholder="..." class="w-full rounded border border-transparent hover:border-surface-300 focus:border-primary-400 bg-transparent text-sm px-3 py-2 outline-none">
                            </td>
                            <td class="p-2">
                                <input type="number" x-model.number="item.price" step="0.01" class="w-full text-left rounded border border-transparent hover:border-surface-300 focus:border-primary-400 bg-transparent text-sm px-3 py-2 outline-none">
                            </td>
                            <td class="p-2">
                                <input type="number" x-model.number="item.discount" min="0" max="100" placeholder="0" class="w-full text-right rounded border border-transparent hover:border-surface-300 focus:border-primary-400 bg-transparent text-sm px-3 py-2 text-surface-500 outline-none">
                            </td>
                            <td class="p-2">
                                <select x-model="item.tax" class="w-full rounded border border-transparent hover:border-surface-300 focus:border-primary-400 bg-transparent text-sm px-2 py-2 outline-none">
                                    <option value="18">IGV 18%</option>
                                    <option value="0">Exento</option>
                                </select>
                            </td>
                            <td class="p-2">
                                <input type="text" x-model="item.name" placeholder="Descripción del producto..." class="w-full rounded border border-transparent hover:border-surface-300 focus:border-primary-400 bg-transparent text-sm px-3 py-2 outline-none font-medium text-surface-700">
                            </td>
                            <td class="p-2">
                                <input type="number" x-model.number="item.qty" min="1" class="w-full text-center rounded border border-transparent hover:border-surface-300 focus:border-primary-400 bg-transparent text-sm px-3 py-2 font-medium outline-none">
                            </td>
                            <td class="p-3 text-right font-medium text-surface-700 text-base">
                                <span x-text="'S/ ' + (item.qty * item.price).toFixed(2)"></span>
                            </td>
                            <td class="p-2 text-center">
                                <button @click="removeItem(index)" class="text-surface-300 hover:text-danger-500 text-xl leading-none">×</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-surface-100">
            <button @click="addItem()" class="flex items-center gap-2 text-primary-600 hover:text-primary-700 font-medium text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Agregar línea
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 border-t border-surface-100">
            <div class="lg:col-span-2 p-6 border-b lg:border-b-0 lg:border-r border-surface-100">
                <h3 class="text-sm font-medium text-surface-700 mb-4">Observaciones y Términos</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-surface-500 mb-2">Observaciones</label>
                        <textarea x-model="notes" placeholder="Notas adicionales..." rows="3" class="w-full rounded-lg border border-surface-200 text-sm px-4 py-3 resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-surface-500 mb-2">Términos y Condiciones</label>
                        <textarea x-model="terms" placeholder="Condiciones de venta, garantías..." rows="3" class="w-full rounded-lg border border-surface-200 text-sm px-4 py-3 resize-none text-surface-500"></textarea>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <h3 class="text-sm font-medium text-surface-700 mb-4">Resumen</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">Subtotal</span>
                        <span class="text-surface-700">S/ <span x-text="subtotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between text-sm" x-show="totalDiscount > 0">
                        <span class="text-surface-500">Descuento</span>
                        <span class="text-danger-500">-S/ <span x-text="totalDiscount.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">IGV (18%)</span>
                        <span class="text-surface-700">S/ <span x-text="totalTax.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-surface-200">
                        <span class="font-medium text-surface-700">Total</span>
                        <span class="text-2xl font-bold text-primary-600">S/ <span x-text="total.toFixed(2)"></span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bloque 3: Pagos (solo facturas/boletas) --}}
    @if($showPayments)
    <div class="bg-white rounded-xl shadow-sm border border-surface-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-medium text-surface-700">Pagos Registrados</h3>
                <p class="text-xs text-surface-500 mt-1">Total pagado: <span class="font-medium text-success-600">S/ <span x-text="totalPaid.toFixed(2)"></span></span> | Saldo: <span class="font-medium" :class="balance <= 0 ? 'text-success-600' : 'text-danger-500'">S/ <span x-text="balance.toFixed(2)"></span></span></p>
            </div>
            <button @click="openPaymentModal()" type="button" class="px-4 py-2 bg-primary-500 text-white rounded-lg text-sm font-medium hover:bg-primary-600 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Registrar Pago
            </button>
        </div>
        
        <template x-if="payments.length > 0">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-surface-500 border-b border-surface-200">
                        <th class="text-left py-2 font-medium">Método</th>
                        <th class="text-left py-2 font-medium">Referencia</th>
                        <th class="text-right py-2 font-medium">Monto</th>
                        <th class="py-2 w-10"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100">
                    <template x-for="(payment, pIndex) in payments" :key="pIndex">
                        <tr>
                            <td class="py-2 capitalize" x-text="payment.method"></td>
                            <td class="py-2 text-surface-500" x-text="payment.reference || '-'"></td>
                            <td class="py-2 text-right font-medium">S/ <span x-text="parseFloat(payment.amount).toFixed(2)"></span></td>
                            <td class="py-2 text-center">
                                <button @click="removePayment(pIndex)" class="text-surface-400 hover:text-danger-500">×</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </template>
        
        <template x-if="payments.length === 0">
            <p class="text-sm text-surface-400 text-center py-4">No hay pagos registrados</p>
        </template>
    </div>
    @endif

    {{-- Bloque 4: Acciones --}}
    <div class="flex justify-end gap-3 pb-8">
        <a href="{{ $route ?: '#' }}" class="px-6 py-3 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm">Cancelar</a>
        <button class="px-6 py-3 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm">Vista previa</button>
        <button @click="submit()" class="px-8 py-3 bg-success-500 hover:bg-success-600 text-white font-medium rounded-lg text-sm flex items-center gap-2 shadow-lg shadow-success-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Guardar
        </button>
    </div>

    {{-- Modal (solo facturas/boletas) --}}
    @if($showPayments)
    <div x-show="showPaymentModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="absolute inset-0 bg-black/50" @click="closePaymentModal()"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md p-6" @click.stop>
            <h3 class="text-lg font-medium text-surface-800 mb-4">Registrar Pago</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-2">Método de Pago</label>
                    <select x-model="newPayment.method" class="w-full rounded-lg border border-surface-200 text-sm px-4 py-2.5">
                        <option value="efectivo">Efectivo</option>
                        <option value="transferencia">Transferencia</option>
                        <option value="tarjeta">Tarjeta</option>
                        <option value="yape">Yape</option>
                        <option value="plin">Plin</option>
                        <option value="deposito">Depósito</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-2">Monto</label>
                    <input type="number" x-model.number="newPayment.amount" step="0.01" class="w-full rounded-lg border border-surface-200 text-sm px-4 py-2.5">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-2">Referencia</label>
                    <input type="text" x-model="newPayment.reference" placeholder="N° operación, voucher..." class="w-full rounded-lg border border-surface-200 text-sm px-4 py-2.5">
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button @click="closePaymentModal()" class="px-4 py-2 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm">Cancelar</button>
                <button @click="addPayment()" class="px-4 py-2 bg-primary-500 text-white font-medium rounded-lg hover:bg-primary-600 text-sm">Agregar</button>
            </div>
        </div>
    </div>
    @endif
</div>
