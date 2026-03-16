@extends('layouts.app')
@section('title', 'Nueva Guía de Remisión')
@section('page-header')
    <x-page-header title="Nueva Guía de Remisión" description="Registra el traslado de bienes">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.dispatch-guides.index') }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <form action="{{ route('sales.dispatch-guides.store') }}" method="POST" id="guide-form" x-data="guideForm()" @submit.prevent="submitForm">
        @csrf
        <div class="space-y-6">

            {{-- Errores --}}
            @if ($errors->any())
                <div class="bg-red-50 text-red-600 p-4 rounded-lg">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Alerta de éxito/error JS --}}
            <div x-show="errorMessage" x-text="errorMessage" class="bg-red-50 text-red-600 p-4 rounded-lg" style="display: none;"></div>

            {{-- Datos Generales --}}
            <div class="bg-white rounded-xl border border-surface-200 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-surface-800 mb-5 flex items-center gap-2">
                    <x-icon name="document-text" class="w-4 h-4 text-primary-500" />
                    Datos Generales
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Serie</label>
                        <input type="text" value="T001" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm bg-surface-50 cursor-not-allowed" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">N° Correlativo</label>
                        <input type="text" value="{{ $nextNumberFormatted }}" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm bg-surface-50 cursor-not-allowed" readonly>
                    </div>
                    
                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Asociar Factura/Boleta (Opcional)</label>
                        <select name="invoice_id" x-model="invoice_id" @change="loadInvoiceData()" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 outline-none">
                            <option value="">Ninguna</option>
                            @foreach($invoices as $invoice)
                                <option value="{{ $invoice->id }}" {{ $selectedInvoice && $selectedInvoice->id == $invoice->id ? 'selected' : '' }}>
                                    {{ $invoice->series }}-{{ str_pad($invoice->number, 8, '0', STR_PAD_LEFT) }} ({{ $invoice->contact->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha de Emisión <span class="text-danger-500">*</span></label>
                        <input type="date" name="issue_date" x-model="issue_date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha de Traslado <span class="text-danger-500">*</span></label>
                        <input type="date" name="transfer_start_date" x-model="transfer_start_date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Motivo del Traslado <span class="text-danger-500">*</span></label>
                        <select name="reason_code" x-model="reason_code" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 outline-none">
                            <option value="">Seleccionar motivo</option>
                            <option value="01">01 - Venta</option>
                            <option value="02">02 - Compra</option>
                            <option value="04">04 - Traslado entre establecimientos</option>
                            <option value="08">08 - Importación</option>
                            <option value="09">09 - Exportación</option>
                            <option value="13">13 - Otros</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Destinatario --}}
            <div class="bg-white rounded-xl border border-surface-200 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-surface-800 mb-5 flex items-center gap-2">
                    <x-icon name="user" class="w-4 h-4 text-primary-500" />
                    Destinatario <span class="text-danger-500">*</span>
                </h3>
                <div class="grid grid-cols-1">
                    <select name="contact_id" x-model="contact_id" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 outline-none">
                        <option value="">Seleccione el Cliente / Destinatario</option>
                        @foreach($contacts as $contact)
                            <option value="{{ $contact->id }}">{{ $contact->document_number }} - {{ $contact->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Punto de Partida y Llegada --}}
            <div class="bg-white rounded-xl border border-surface-200 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-surface-800 mb-5 flex items-center gap-2">
                    <x-icon name="map" class="w-4 h-4 text-primary-500" />
                    Ruta de Traslado
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4 p-4 bg-surface-50 rounded-lg border border-surface-200">
                        <p class="text-xs font-semibold text-surface-500 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-primary-500 text-white flex items-center justify-center text-xs">A</span>
                            Punto de Partida
                        </p>
                        <x-input name="origin_ubigeo" x-model="origin_ubigeo" label="Ubigeo" placeholder="Ej: 150101" />
                        <x-input name="origin_address" x-model="origin_address" label="Dirección Partida *" placeholder="Dirección completa" required />
                    </div>
                    <div class="space-y-4 p-4 bg-surface-50 rounded-lg border border-surface-200">
                        <p class="text-xs font-semibold text-surface-500 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-success-500 text-white flex items-center justify-center text-xs">B</span>
                            Punto de Llegada
                        </p>
                        <x-input name="destination_ubigeo" x-model="destination_ubigeo" label="Ubigeo" placeholder="Ej: 040101" />
                        <x-input name="destination_address" x-model="destination_address" label="Dirección Llegada *" placeholder="Dirección completa" required />
                    </div>
                </div>
            </div>

            {{-- Transporte --}}
            <div class="bg-white rounded-xl border border-surface-200 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-surface-800 mb-5 flex items-center gap-2">
                    <x-icon name="truck" class="w-4 h-4 text-primary-500" />
                    Transporte
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Modalidad de Transporte <span class="text-danger-500">*</span></label>
                        <select name="transport_mode" x-model="transport_mode" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 outline-none">
                            <option value="01">01 - Transporte público</option>
                            <option value="02">02 - Transporte privado</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Peso Bruto Total (KGM)</label>
                        <input type="number" step="0.01" name="weight" x-model="weight" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 outline-none">
                    </div>
                </div>

                {{-- Transportista Público --}}
                <div x-show="transport_mode === '01'" class="grid grid-cols-1 md:grid-cols-3 gap-5 p-4 bg-surface-50 rounded-lg border border-surface-200">
                    <x-input name="carrier_document_number" x-model="carrier_document_number" label="RUC Empresa Transportista" placeholder="20123456789" />
                    <x-input name="carrier_name" x-model="carrier_name" label="Razón Social Transportista" placeholder="Transportes SAC" />
                    <x-input name="vehicle_plate" x-model="vehicle_plate" label="Placa" placeholder="ABC-123" />
                </div>

                {{-- Transportista Privado --}}
                <div x-show="transport_mode === '02'" class="grid grid-cols-1 md:grid-cols-3 gap-5 p-4 bg-surface-50 rounded-lg border border-surface-200" style="display: none;">
                    <x-input name="driver_document_number" x-model="driver_document_number" label="DNI/RUC Conductor" placeholder="12345678" />
                    <x-input name="driver_name" x-model="driver_name" label="Nombre Conductor" placeholder="Juan Perez" />
                    <x-input name="driver_license" x-model="driver_license" label="Licencia" placeholder="Q12345678" />
                </div>
            </div>

            {{-- Items --}}
            <div class="bg-white rounded-xl border border-surface-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-surface-100">
                    <h3 class="text-sm font-semibold text-surface-800 flex items-center gap-2">
                        <x-icon name="cube" class="w-4 h-4 text-primary-500" />
                        Bienes a Trasladar
                    </h3>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-surface-50 text-xs text-surface-500 border-b border-surface-200">
                            <th class="text-left p-4 font-medium">#</th>
                            <th class="text-left p-4 font-medium">Producto / Descripción</th>
                            <th class="text-left p-4 font-medium w-36">Unidad</th>
                            <th class="text-right p-4 font-medium w-32">Cantidad</th>
                            <th class="p-4 w-10"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-100">
                        <template x-for="(item, i) in items" :key="item.id">
                            <tr class="hover:bg-surface-50/50">
                                <td class="p-3 text-center text-surface-400 text-xs" x-text="i + 1"></td>
                                <td class="p-2">
                                    <div class="flex gap-2 min-w-[300px]">
                                        <select x-model="item.product_id" @change="productSelected(item)" class="flex-1 rounded border border-surface-200 hover:border-surface-300 focus:border-primary-400 bg-white text-sm px-2 py-2 outline-none">
                                            <option value="">-- Entrada Manual --</option>
                                            <template x-for="prod in productsList" :key="prod.id">
                                                <option :value="prod.id" x-text="prod.name"></option>
                                            </template>
                                        </select>
                                        <template x-if="!item.product_id">
                                            <input type="text" x-model="item.name" required placeholder="Descripción del bien..."
                                                class="flex-1 rounded border border-surface-200 hover:border-surface-300 focus:border-primary-400 bg-white text-sm px-3 py-2 outline-none">
                                        </template>
                                        <button type="button" @click="openProductModal(i)" class="p-2 border border-surface-200 rounded text-primary-500 hover:bg-primary-50 hover:border-primary-200 transition-colors" title="Registrar nuevo producto">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        </button>
                                    </div>
                                </td>
                                <td class="p-2">
                                    <select x-model="item.unit_of_measure" class="w-full rounded border border-surface-200 hover:border-surface-300 focus:border-primary-400 bg-white text-sm px-2 py-2 outline-none">
                                        <option value="NIU">Unidad (NIU)</option>
                                        <option value="KGM">Kilogramo (KGM)</option>
                                        <option value="MTR">Metro (MTR)</option>
                                        <option value="LTR">Litro (LTR)</option>
                                        <option value="BX">Caja (BX)</option>
                                    </select>
                                </td>
                                <td class="p-2">
                                    <input type="number" x-model.number="item.quantity" min="0.1" step="0.01" required
                                        class="w-full text-right rounded border border-surface-200 hover:border-surface-300 focus:border-primary-400 bg-white text-sm px-3 py-2 font-medium outline-none">
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" @click="removeItem(i)" class="text-surface-300 hover:text-danger-500 text-xl">×</button>
                                </td>
                            </tr>
                        </template>
                        <tr>
                            <td colspan="5" class="px-6 py-3 border-t border-surface-100">
                                <button @click="addItem()" type="button" class="flex items-center gap-2 text-primary-600 hover:text-primary-700 font-medium text-sm">
                                    <x-icon name="plus" class="w-4 h-4" />
                                    Agregar bien
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Acciones --}}
            <div class="flex justify-end gap-3 pb-8">
                <a href="{{ route('sales.dispatch-guides.index') }}" class="px-6 py-3 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm">Cancelar</a>
                <button type="submit" :disabled="submitting"
                    class="px-8 py-3 bg-success-500 hover:bg-success-600 text-white font-medium rounded-lg text-sm flex items-center gap-2 shadow-lg shadow-success-500/20 disabled:opacity-50">
                    <span x-show="!submitting"><x-icon name="check" class="w-5 h-5 inline-block" /> Guardar Guía</span>
                    <span x-show="submitting"><x-icon name="arrow-path" class="w-5 h-5 inline-block animate-spin" /> Procesando...</span>
                </button>
            </div>
        </div>
    </form>

    {{-- Modal para nuevo producto --}}
    <div x-show="showProductModal" class="fixed inset-0 z-50 flex items-center justify-center bg-surface-900/50 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4" @click.away="showProductModal = false">
            <div class="px-6 py-4 border-b border-surface-100 flex justify-between items-center bg-surface-50 rounded-t-xl">
                <h3 class="font-bold text-surface-800 flex items-center gap-2">
                    <x-icon name="cube" class="w-5 h-5 text-primary-500" />
                    Registrar Nuevo Bien
                </h3>
                <button type="button" @click="showProductModal = false" class="text-surface-400 hover:text-surface-600">
                    <x-icon name="x-mark" class="w-5 h-5" />
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Nombre del Producto / Bien <span class="text-danger-500">*</span></label>
                    <input type="text" x-model="newProduct.name" class="w-full rounded border border-surface-200 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" placeholder="Ej: Laptop Lenovo Thinkpad">
                </div>
            </div>
            <div class="px-6 py-4 border-t border-surface-100 flex justify-end gap-3 bg-surface-50 rounded-b-xl">
                <button type="button" @click="showProductModal = false" class="px-4 py-2 text-sm font-medium text-surface-600 bg-white border border-surface-300 rounded-lg hover:bg-surface-50">Cancelar</button>
                <button type="button" @click="saveProduct()" :disabled="savingProduct" class="px-4 py-2 text-sm font-medium w-32 justify-center text-white bg-primary-600 rounded-lg hover:bg-primary-700 shadow-sm disabled:opacity-50 flex items-center gap-2">
                    <span x-show="!savingProduct">Guardar</span>
                    <span x-show="savingProduct"><x-icon name="arrow-path" class="w-4 h-4 animate-spin inline-block" /></span>
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function guideForm() {
        const initialDate = '{{ date("Y-m-d") }}';
        return { 
            // Form fields
            invoice_id: '{{ $selectedInvoice ? $selectedInvoice->id : "" }}',
            contact_id: '{{ $selectedInvoice ? $selectedInvoice->contact_id : "" }}',
            issue_date: initialDate,
            transfer_start_date: initialDate,
            reason_code: '01',
            transport_mode: '01',
            weight: 0,
            origin_ubigeo: '',
            origin_address: '',
            destination_ubigeo: '',
            destination_address: '{{ $selectedInvoice && $selectedInvoice->contact->address ? $selectedInvoice->contact->address : "" }}',
            
            carrier_document_number: '',
            carrier_name: '',
            vehicle_plate: '',
            
            driver_document_number: '',
            driver_name: '',
            driver_license: '',

            items: {!! $selectedInvoice ? collect($selectedInvoice->items)->map(function($item) {
                return [
                    'id' => uniqid(),
                    'product_id' => $item->product_id,
                    'name' => $item->name,
                    'quantity' => $item->quantity,
                    'unit_of_measure' => 'NIU'
                ];
            })->toJson() : "[{ id: Date.now(), product_id: '', name: '', unit_of_measure: 'NIU', quantity: 1 }]" !!},

            productsList: {!! $products->toJson() !!},
            showProductModal: false,
            savingProduct: false,
            activeItemIndex: null,
            newProduct: { name: '', type: 'producto', sale_price: 0 },

            submitting: false,
            errorMessage: '',

            addItem() { 
                this.items.push({ id: Date.now(), product_id: '', name: '', unit_of_measure: 'NIU', quantity: 1 }); 
            },
            removeItem(i) { 
                this.items.splice(i, 1); 
                if (!this.items.length) this.addItem(); 
            },
            
            productSelected(item) {
                if(item.product_id) {
                    const prod = this.productsList.find(p => p.id == item.product_id);
                    if(prod) {
                        item.name = prod.name;
                    }
                } else {
                    item.name = '';
                }
            },

            openProductModal(index) {
                this.activeItemIndex = index;
                this.newProduct = { name: '', type: 'producto', sale_price: 0, stock: 0 };
                this.showProductModal = true;
            },

            async saveProduct() {
                if(!this.newProduct.name.trim()) {
                    alert("Por favor, ingresa el nombre del producto.");
                    return;
                }
                
                this.savingProduct = true;
                this.newProduct.sku = 'BIEN-' + Date.now().toString().slice(-6);
                
                try {
                    const response = await fetch('{{ route("inventory.products.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.newProduct)
                    });

                    if (response.ok) {
                        const data = await response.json();
                        this.productsList.push(data.product);
                        
                        if (this.activeItemIndex !== null) {
                            this.items[this.activeItemIndex].product_id = data.product.id;
                            this.items[this.activeItemIndex].name = data.product.name;
                        }
                        
                        this.showProductModal = false;
                    } else {
                        const err = await response.json();
                        alert(err.message || 'Error al guardar el producto.');
                        console.error(err);
                    }
                } catch(e) {
                    console.error(e);
                    alert('Error de conexión al guardar el producto.');
                } finally {
                    this.savingProduct = false;
                }
            },
            
            loadInvoiceData() {
                if (!this.invoice_id) return;
                window.location.href = "{{ route('sales.dispatch-guides.create') }}?invoice_id=" + this.invoice_id;
            },

            async submitForm() {
                this.submitting = true;
                this.errorMessage = '';

                try {
                    const response = await fetch("{{ route('sales.dispatch-guides.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            invoice_id: this.invoice_id,
                            contact_id: this.contact_id,
                            issue_date: this.issue_date,
                            transfer_start_date: this.transfer_start_date,
                            reason_code: this.reason_code,
                            transport_mode: this.transport_mode,
                            weight: this.weight,
                            origin_ubigeo: this.origin_ubigeo,
                            origin_address: this.origin_address,
                            destination_ubigeo: this.destination_ubigeo,
                            destination_address: this.destination_address,
                            carrier_document_number: this.carrier_document_number,
                            carrier_name: this.carrier_name,
                            vehicle_plate: this.vehicle_plate,
                            driver_document_number: this.driver_document_number,
                            driver_name: this.driver_name,
                            driver_license: this.driver_license,
                            items: this.items
                        })
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Error al guardar la guía.');
                    }

                    window.location.href = "{{ route('sales.dispatch-guides.index') }}";

                } catch (error) {
                    this.errorMessage = error.message;
                    console.error(error);
                } finally {
                    this.submitting = false;
                }
            }
        }
    }
    </script>
    @endpush
@endsection
