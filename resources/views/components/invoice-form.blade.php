@props([
    'type' => 'factura',
    'title' => 'Nuevo Comprobante',
    'route' => '',
    'showTypeToggle' => true,
    'mode' => 'sales',
    'number' => '',
    'contacts' => [],
    'products' => [],
    'businessName' => 'AGENCIA DN',
    'businessRuc' => '10733588121',
    'businessLogo' => 'AD',
    'storeRoute' => '',
    'indexRoute' => '',
    'updateRoute' => '',
    'initialData' => null,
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

    $showPayments = in_array($type, ['factura', 'boleta', 'notaventa']) && !in_array($mode, ['purchases']);
    $isPurchase = $mode === 'purchases';
@endphp

@push('scripts')
<script>
function invoiceForm() {
    const initial = @json($initialData);
    return {
        documentType: initial ? initial.type || '{{ $type }}' : '{{ $type }}',
        mode: '{{ $mode }}',
        operationType: '{{ $isPurchase ? 'compras' : 'ventas' }}',
        currency: initial ? (initial.currency || 'PEN') : 'PEN',
        warehouse: 'principal',
        priceList: 'general',
        seller: '',
        clientSearch: '',
        client: initial ? initial.contact : null,
        supplierSearch: '',
        supplier: initial ? initial.contact : null,
        issueDate: initial ? (initial.date || initial.issue_date || '{{ date('Y-m-d') }}').split('T')[0] : '{{ date('Y-m-d') }}',
        dueDate: initial ? (initial.valid_until || initial.due_date || '').split('T')[0] : '{{ date('Y-m-d') }}',
        documentNumber: (initial && initial.number) ? initial.number : '{{ $number ?: '0001' }}',
        paymentCondition: initial ? (initial.payment_condition || 'contado') : 'contado',
        selectedEntityId: initial ? initial.contact_id : '',
        items: (initial && Array.isArray(initial.items)) ? initial.items.map((i, idx) => ({
            id: Date.now() + idx,
            product_id: i.product_id,
            reference: i.reference || (i.product ? i.product.sku : ''),
            name: i.name || (i.product ? i.product.name : ''),
            description: i.description || (i.product ? i.product.description : ''),
            unit_price: parseFloat(i.unit_price || i.price || 0),
            discount: 0,
            tax: 18,
            quantity: parseFloat(i.quantity || i.qty || 1)
        })) : [
            { id: 1, product_id: '', reference: '', name: '', description: '', unit_price: 0, discount: 0, tax: 18, quantity: 1 }
        ],
        notes: initial ? initial.notes : '',
        terms: initial ? initial.terms : '',
        payments: initial ? (initial.payments || []) : [],
        showPaymentModal: false,
        newPayment: { method: 'efectivo', amount: 0, reference: '' },
        entityResults: [],
        productResults: [],
        searchingEntity: false,
        activeItemIndex: null,
        submitting: false,
        frequency: initial ? initial.frequency : 'mensual',
        startDate: initial ? initial.start_date : '{{ date('Y-m-d') }}',
        allContacts: @json($contacts),
        allProducts: @json($products),
        newContacts: [], // Para contactos añadidos dinámicamente
        newProducts: [], // Para productos añadidos dinámicamente
        extraData: initial || {}, // Almacenar datos extra pasados desde el inicio

        // Para nuevos registros
        newEntity: {
            document_type: 'DNI',
            document_number: '',
            name: '',
            address: '',
            email: '',
            phone: ''
        },
        newProduct: {
            type: 'producto',
            sku: '',
            name: '',
            sale_price: 0,
            purchase_price: 0,
            stock: 0,
            unit_type: 'NIU'
        },

        init() {
            this.$nextTick(() => {
                const textareas = document.querySelectorAll('textarea');
                textareas.forEach(ta => {
                    ta.style.height = 'auto';
                    ta.style.height = ta.scrollHeight + 'px';
                });
            });
        },
        savingEntity: false,
        savingProduct: false,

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
            return this.items.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
        },
        get totalDiscount() {
            return this.items.reduce((sum, item) => sum + (item.quantity * item.unit_price * (item.discount / 100)), 0);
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
            this.items.push({ id: Date.now(), product_id: '', reference: '', name: '', description: '', unit_price: 0, discount: 0, tax: 18, quantity: 1 });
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

        async searchEntities(force = false) {
            const query = this.isPurchase ? this.supplierSearch : this.clientSearch;
            if (query.length < 2 && !force) {
                this.entityResults = [];
                return;
            }
            this.searchingEntity = true;
            try {
                const type = this.isPurchase ? 'proveedor' : 'cliente';
                const res = await fetch(`/contacts/search?type=${type}&q=${query}`);
                this.entityResults = await res.json();
            } finally {
                this.searchingEntity = false;
            }
        },

        selectEntity(entity) {
            if (this.isPurchase) {
                this.supplier = entity;
                this.supplierSearch = entity.name;
            } else {
                this.client = entity;
                this.clientSearch = entity.name;
            }
            this.selectedEntityId = entity.id;
            this.entityResults = [];
        },

        async saveNewEntity() {
            this.savingEntity = true;
            try {
                const response = await fetch('{{ route("contacts.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        ...this.newEntity,
                        type: this.isPurchase ? 'proveedor' : 'cliente'
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    this.allContacts.push(data.contact);
                    this.newContacts.push(data.contact); // Añadir a la lista dinámica
                    this.selectEntity(data.contact);
                    this.$dispatch('close-modal-entity');
                    this.$dispatch('notify', { message: 'Contacto registrado correctamente', type: 'success' });
                    // Resetear form
                    this.newEntity = { document_type: 'DNI', document_number: '', name: '', address: '', email: '', phone: '' };
                } else {
                    const err = await response.json();
                    alert(err.message || 'Error al guardar contacto');
                }
            } finally {
                this.savingEntity = false;
            }
        },

        async searchProducts(index, force = false) {
            const query = this.items[index].name;
            if (query.length < 2 && !force) {
                this.productResults = [];
                return;
            }
            this.activeItemIndex = index;
            const res = await fetch(`/products/search?q=${query}`);
            this.productResults = await res.json();
        },

        selectProduct(product) {
            const item = this.items[this.activeItemIndex];
            item.product_id = product.id;
            item.name = product.name;
            item.description = product.description || '';
            item.unit_price = parseFloat(product.sale_price);
            item.reference = product.sku;
            this.productResults = [];
            
            // Ajustar altura del textarea de descripción
            this.$nextTick(() => {
                const textareas = document.querySelectorAll('textarea');
                textareas.forEach(ta => {
                    ta.style.height = 'auto';
                    ta.style.height = ta.scrollHeight + 'px';
                });
            });
            
            this.activeItemIndex = null;
        },

        async saveNewProduct() {
            this.savingProduct = true;
            // Generar SKU si está vacío
            if (!this.newProduct.sku) {
                this.newProduct.sku = (this.newProduct.type === 'producto' ? 'PROD-' : 'SERV-') + Date.now().toString().slice(-6);
            }
            
            try {
                const response = await fetch('{{ route("inventory.products.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(this.newProduct)
                });

                if (response.ok) {
                    const product = await response.json();
                    this.allProducts.push(product);
                    this.newProducts.push(product); // Añadir a la lista dinámica
                    // Si hay un item activo (del buscador), lo asignamos ahí
                    if (this.activeItemIndex !== null) {
                        this.selectProduct(product);
                    } else {
                        // Si no, lo agregamos al final o al primer item vacío
                        let emptyIndex = this.items.findIndex(i => !i.product_id);
                        if (emptyIndex === -1) {
                            this.addItem();
                            emptyIndex = this.items.length - 1;
                        }
                        this.activeItemIndex = emptyIndex;
                        this.selectProduct(product);
                    }
                    this.$dispatch('close-modal-quick-product');
                    this.$dispatch('notify', { message: 'Producto registrado correctamente', type: 'success' });
                    // Resetear form
                    this.newProduct = { type: 'producto', sku: '', name: '', sale_price: 0, purchase_price: 0, stock: 0, unit_type: 'NIU' };
                } else {
                    const err = await response.json();
                    alert(err.message || 'Error al guardar producto');
                }
            } finally {
                this.savingProduct = false;
            }
        },

        async submit() {
            const contact = this.isPurchase ? this.supplier : this.client;
            if (!contact) {
                alert('Debe seleccionar un ' + this.entityLabel);
                return;
            }

            this.submitting = true;
            const data = {
                type: this.documentType,
                number: this.getSeriePrefix() + this.documentNumber,
                contact_id: contact.id,
                date: this.issueDate, 
                issue_date: this.issueDate, 
                valid_until: this.dueDate,
                notes: this.notes,
                // Totals
                subtotal: this.subtotal,
                total_igv: this.totalTax,
                total_amount: this.total,
                payments: this.payments,
                // Recurrence Fields (if present)
                frequency: this.frequency || null,
                start_date: this.startDate || null,
                items: this.items.filter(i => i.product_id || (i.name && i.unit_price > 0)).map(i => ({
                    product_id: i.product_id,
                    name: i.name,
                    description: i.description,
                    quantity: i.quantity,
                    unit_price: i.unit_price
                })),
                ...(this.extraData || {})
            };

            if (data.items.length === 0) {
                alert('Debe agregar al menos un item válido');
                this.submitting = false;
                return;
            }

            let url = '{{ $storeRoute ?: route("sales.invoices.store", [], false) }}';
            let redirectUrl = '{{ $indexRoute ?: ($route ?: route("sales.invoices.index", [], false)) }}';
            
            // Si es cotización y no se pasaron rutas, usamos las de cotización
            if (this.documentType === 'cotizacion' && !'{{ $storeRoute }}') {
                url = '{{ route("sales.quotations.store", [], false) }}';
                redirectUrl = '{{ route("sales.quotations.index", [], false) }}';
            }

            try {
                const initial = @json($initialData ?? null); 
                const formData = {
                    ...data, 
                    extraData: this.extraData,
                    _token: '{{ csrf_token() }}',
                };
                
                let method = 'POST';
                if (initial && initial.id) {
                    formData._method = 'PUT';
                    url = '{{ $updateRoute }}' || '{{ $storeRoute }}' || '';
                    if (url.includes(':id')) {
                        url = url.replace(':id', initial.id);
                    } else if (!url.endsWith(initial.id) && !url.includes('/' + initial.id)) {
                        url = url.replace(/\/$/, '') + '/' + initial.id;
                    }
                    
                    if (!url || url === 'null') {
                        if (this.documentType === 'cotizacion') {
                            url = '{{ route("sales.quotations.index", [], false) }}' + '/' + initial.id;
                        } else {
                            url = '{{ route("sales.invoices.index", [], false) }}' + '/' + initial.id;
                        }
                    }
                    method = 'POST';
                }

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(formData)
                });

                if (response.ok) {
                    const msg = initial && initial.id ? 'Actualizado correctamente' : 'Creado con éxito';
                    
                    // Disparar evento de notificación de forma segura
                    window.dispatchEvent(new CustomEvent('notify', { 
                        detail: { message: msg, type: 'success' } 
                    }));
                    
                    setTimeout(() => {
                        window.location.href = redirectUrl;
                    }, 800);
                } else {
                    let errorMessage = 'Error al guardar';
                    try {
                        const err = await response.json();
                        errorMessage = err.message || errorMessage;
                    } catch (e) {
                         errorMessage = 'Error en el servidor (' + response.status + ')';
                    }
                    alert(errorMessage);
                }
            } catch (e) {
                console.error('Fetch error:', e);
                alert('Error técnico: ' + e.message + '. Esto suele pasar si el servidor está apagado o hay un problema de red.');
            } finally {
                this.submitting = false;
            }
        }
    }
}
</script>
@endpush

<div x-data="invoiceForm()" class="max-w-full space-y-6">
    {{ $top ?? '' }}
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
                    <div class="w-14 h-14 bg-primary-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">{{ $businessLogo }}</div>
                    <div>
                        <h2 class="font-bold text-surface-800 text-lg">{{ $businessName }}</h2>
                        <p class="text-sm text-surface-500">RUC: {{ $businessRuc }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs text-surface-500 uppercase mb-2" x-text="documentType.charAt(0).toUpperCase() + documentType.slice(1)"></p>
                    <div class="flex items-center justify-end gap-2">
                        <span class="text-surface-400 font-medium" x-text="getSeriePrefix()"></span>
                        <input type="text" x-model="documentNumber" class="w-48 text-right border-2 border-primary-300 rounded-lg px-3 py-2 text-xl font-bold text-primary-600 bg-primary-50 focus:outline-none">
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-5 border-b border-surface-100">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="relative">
                    <label class="block text-sm font-medium text-surface-700 mb-2" x-text="entityLabel"></label>
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <x-select name="entity_id" placeholder="Seleccione..." 
                                x-model="selectedEntityId"
                                @change="
                                    let id = $event.target.value;
                                    let found = allContacts.find(c => c.id == id);
                                    if(found) selectEntity(found);
                                ">
                                @foreach ($contacts as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->document_number }})</option>
                                @endforeach
                                <template x-for="c in newContacts" :key="c.id">
                                    <option :value="c.id" x-text="c.name + ' (' + c.document_number + ')'"></option>
                                </template>
                            </x-select>
                        </div>
                        <button type="button" @click="$dispatch('open-modal-entity')" class="mt-px p-2.5 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors" title="Nuevo">
                            <x-icon name="plus" class="w-5 h-5" />
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <x-input type="date" label="Emisión" x-model="issueDate" />
                    <x-select name="condition" label="Pago" x-model="paymentCondition">
                        <option value="contado">Contado</option>
                        <option value="credito">Crédito</option>
                    </x-select>
                    <x-input type="date" label="Vencimiento" x-model="dueDate" />
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-surface-50 text-[11px] uppercase tracking-wider text-surface-500 border-b border-surface-200">
                        <th class="text-left p-4 font-semibold w-12">#</th>
                        <th class="text-left p-4 font-semibold w-64">Producto / Servicio</th>
                        <th class="text-left p-4 font-semibold min-w-[200px]">Descripción / Detalle</th>
                        <th class="text-left p-4 font-semibold w-24">Ref.</th>
                        <th class="text-center p-4 font-semibold w-24">Cant.</th>
                        <th class="text-right p-4 font-semibold w-32">P. Unitario</th>
                        <th class="text-right p-4 font-semibold w-32">Total</th>
                        <th class="w-12"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100">
                    <template x-for="(item, index) in items" :key="item.id">
                        <tr class="hover:bg-surface-50/40 group transition-colors">
                            <td class="p-3 text-center text-surface-400 text-xs font-mono" x-text="index + 1"></td>
                            <td class="p-2">
                                <div class="relative">
                                    <select 
                                        x-model="item.product_id"
                                        @change="
                                            let id = $event.target.value;
                                            let found = allProducts.find(p => p.id == id);
                                            if(found) {
                                                activeItemIndex = index;
                                                selectProduct(found);
                                            }
                                        "
                                        class="w-full bg-white border border-surface-200 rounded-lg text-sm px-3 py-2 outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 font-bold text-surface-800 transition-all appearance-none cursor-pointer">
                                        <option value="">-- Buscar --</option>
                                        @foreach ($products as $p)
                                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                                        @endforeach
                                        <template x-for="p in newProducts" :key="p.id">
                                            <option :value="p.id" x-text="p.name"></option>
                                        </template>
                                    </select>
                                    <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-surface-400">
                                        <x-icon name="chevron-down" class="w-4 h-4" />
                                    </div>
                                </div>
                            </td>
                            <td class="p-2">
                                <textarea x-model="item.description" 
                                    placeholder="Detalles adicionales..."
                                    rows="1"
                                    class="w-full bg-transparent border-transparent hover:border-surface-200 focus:border-primary-300 focus:bg-white rounded-lg text-sm px-3 py-2 outline-none text-surface-600 italic transition-all resize-none overflow-hidden"
                                    @input="$el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px'"></textarea>
                            </td>
                            <td class="p-2">
                                <span class="text-xs text-surface-400 font-mono" x-text="item.reference || '-'"></span>
                            </td>
                            <td class="p-2">
                                <input type="number" x-model.number="item.quantity" min="1" class="w-full text-center bg-white border border-surface-200 rounded-lg text-sm px-2 py-2 font-bold outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400">
                            </td>
                            <td class="p-2 text-right">
                                <div class="relative">
                                    <span class="absolute left-2 top-1/2 -translate-y-1/2 text-surface-400 text-[10px] font-bold">S/</span>
                                    <input type="number" x-model.number="item.unit_price" step="0.01" class="w-full text-right bg-white border border-surface-200 rounded-lg text-sm pl-6 pr-2 py-2 font-semibold outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400">
                                </div>
                            </td>
                            <td class="p-3 text-right font-bold text-surface-800 text-sm">
                                <span x-text="'S/ ' + (item.quantity * item.unit_price).toFixed(2)"></span>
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
            <button type="button" @click="$dispatch('open-modal-quick-product')" class="flex items-center gap-2 text-surface-500 hover:text-surface-700 font-medium text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                Nuevo Producto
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
    <div class="px-6 py-8 bg-surface-50/50 border-t border-surface-100 flex justify-end gap-3">
        @if(isset($actions_custom))
            {{ $actions_custom }}
        @else
            <a href="{{ $indexRoute ?: '#' }}" class="px-6 py-3 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm transition-colors">Cancelar</a>
            <button class="px-6 py-3 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm transition-colors">Vista previa</button>
            <button @click="submit()" class="px-8 py-3 bg-success-500 hover:bg-success-600 text-white font-medium rounded-lg text-sm flex items-center gap-2 shadow-lg shadow-success-500/20 transition-all" ::disabled="submitting">
                <template x-if="!submitting">
                    <div class="flex items-center gap-2">
                        <x-icon name="check-circle" class="w-5 h-5" />
                        <span>Guardar Comprobante</span>
                    </div>
                </template>
                <template x-if="submitting">
                    <div class="flex items-center gap-2">
                        <x-icon name="arrow-path" class="w-5 h-5 animate-spin" />
                        <span>Guardando...</span>
                    </div>
                </template>
            </button>
        @endisset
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
                <button @click="closePaymentModal()" type="button" class="px-4 py-2 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm">Cancelar</button>
                <button @click="addPayment()" type="button" class="px-4 py-2 bg-primary-500 text-white font-medium rounded-lg hover:bg-primary-600 text-sm">Agregar</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Rápido: Nuevo Cliente/Proveedor --}}
    <x-modal id="entity" :title="$isPurchase ? 'Nuevo Proveedor' : 'Nuevo Cliente'" size="md">
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-1">
                    <label class="block text-sm font-medium text-surface-700 mb-1">Tipo Doc.</label>
                    <select x-model="newEntity.document_type" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2">
                        <option value="DNI">DNI</option>
                        <option value="RUC">RUC</option>
                        <option value="CE">C.E.</option>
                    </select>
                </div>
                <div class="col-span-1">
                    <label class="block text-sm font-medium text-surface-700 mb-1">Número</label>
                    <div class="flex gap-1">
                        <input type="text" x-model="newEntity.document_number" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2" placeholder="Documento">
                        <button type="button" @click="alert('Buscando...')" class="p-2 bg-surface-100 rounded-lg hover:bg-surface-200">
                            <x-icon name="magnifying-glass" class="w-4 h-4" />
                        </button>
                    </div>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1">Nombre o Razón Social</label>
                <input type="text" x-model="newEntity.name" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2" placeholder="Nombre completo">
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1">Dirección</label>
                <input type="text" x-model="newEntity.address" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2" placeholder="Dirección opcional">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">Email</label>
                    <input type="email" x-model="newEntity.email" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2" placeholder="Email opcional">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">Teléfono</label>
                    <input type="text" x-model="newEntity.phone" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2" placeholder="Teléfono opcional">
                </div>
            </div>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" type="button" @click="$dispatch('close-modal-entity')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" type="button" @click="saveNewEntity()" ::disabled="savingEntity">
                <template x-if="!savingEntity"><span>Guardar</span></template>
                <template x-if="savingEntity"><x-icon name="arrow-path" class="w-4 h-4 animate-spin" /></template>
            </x-btn>
        </x-slot:footer>
    </x-modal>
    {{-- Modal Rápido: Nuevo Producto --}}
    <x-modal id="quick-product" title="Nuevo Producto/Servicio" size="md">
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">Tipo</label>
                    <select x-model="newProduct.type" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2">
                        <option value="producto">Producto</option>
                        <option value="servicio">Servicio</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">SKU / Código</label>
                    <input type="text" x-model="newProduct.sku" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2" placeholder="Opcional">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1">Nombre</label>
                <input type="text" x-model="newProduct.name" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2" placeholder="Nombre descriptivo">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1">Precio Venta</label>
                    <input type="number" x-model.number="newProduct.sale_price" step="0.01" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2" placeholder="0.00">
                </div>
                <div x-show="newProduct.type === 'producto'">
                    <label class="block text-sm font-medium text-surface-700 mb-1">Stock Inicial</label>
                    <input type="number" x-model.number="newProduct.stock" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2" placeholder="0">
                </div>
                <div x-show="newProduct.type === 'servicio'">
                    <label class="block text-sm font-medium text-surface-700 mb-1">Unidad</label>
                    <select x-model="newProduct.unit_type" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2">
                        <option value="ZZ">Servicio (ZZ)</option>
                        <option value="NIU">Unidad (NIU)</option>
                    </select>
                </div>
            </div>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" type="button" @click="$dispatch('close-modal-quick-product')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" type="button" @click="saveNewProduct()" ::disabled="savingProduct">
                <template x-if="!savingProduct"><span>Guardar Producto</span></template>
                <template x-if="savingProduct"><x-icon name="arrow-path" class="w-4 h-4 animate-spin" /></template>
            </x-btn>
        </x-slot:footer>
    </x-modal>
</div>
