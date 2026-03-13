@extends('layouts.app')

@section('title', 'Nueva Guía de Remisión')

@section('page-header')
    <x-page-header title="Nueva Guía de Remisión" description="Crear guía de remisión electrónica">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.dispatch-guides.index') }}">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" @click="$dispatch('open-modal-dispatch-guide')">Guardar Guía</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$series = ['T001', 'T002', 'T003'];
$clientes = [
    (object)['id' => 1, 'nombre' => 'Comercial Andina S.A.C.', 'documento' => '20123456789', 'tipo' => 'RUC', 'direccion' => 'Av. Principal 123, Lima'],
    (object)['id' => 2, 'nombre' => 'Constructora Norte S.A.C.', 'documento' => '20123456790', 'tipo' => 'RUC', 'direccion' => 'Av. Norte 456, Callao'],
    (object)['id' => 3, 'nombre' => 'Tech Solutions S.A.', 'documento' => '10456789234', 'tipo' => 'DNI', 'direccion' => 'Av. Lima 789, Lima'],
];
$destinatarios = [
    (object)['id' => 1, 'nombre' => 'Distribuciones Sur S.A.C.', 'documento' => '20123456791', 'tipo' => 'RUC', 'direccion' => 'Av. Sur 321, Lima'],
    (object)['id' => 2, 'nombre' => 'Almacenes Centro', 'documento' => '20123456792', 'tipo' => 'RUC', 'direccion' => 'Jr. Centro 654, Lima'],
];
$productos = [
    (object)['id' => 1, 'codigo' => 'PROD-001', 'nombre' => 'Laptop Dell Inspiron 15', 'peso' => 2.5, 'unidad' => 'UND'],
    (object)['id' => 2, 'codigo' => 'PROD-002', 'nombre' => 'Mouse Inalámbrico', 'peso' => 0.1, 'unidad' => 'UND'],
    (object)['id' => 3, 'codigo' => 'PROD-003', 'nombre' => 'Teclado Mecánico', 'peso' => 0.8, 'unidad' => 'UND'],
    (object)['id' => 'transporte', 'codigo' => 'SERV-001', 'nombre' => 'Servicio de transporte', 'peso' => 0, 'unidad' => 'GLB'],
];
$transportistas = [
    (object)['id' => 1, 'nombre' => 'Transportes Lima S.A.C.', 'documento' => '20123456789', 'tipo' => 'RUC', 'placa' => 'ABC-123', 'marca' => 'Toyota', 'modelo' => 'Hilux'],
    (object)['id' => 2, 'nombre' => 'Juan Pérez García', 'documento' => '10456789123', 'tipo' => 'DNI', 'licencia' => 'CD-123456'],
];
$motivos = [
    ['cod' => '01', 'desc' => 'Venta'],
    ['cod' => '02', 'desc' => 'Compra'],
    ['cod' => '03', 'desc' => 'Traslado entre establecimientos de la misma empresa'],
    ['cod' => '04', 'desc' => 'Traslado por consignación'],
    ['cod' => '05', 'desc' => 'Devolución'],
    ['cod' => '06', 'desc' => 'Recojo de bienes siniestrados'],
    ['cod' => '07', 'desc' => 'Traslado de bienes para transformación'],
    ['cod' => '08', 'desc' => 'Traslado de bienes por reparación'],
    ['cod' => '09', 'desc' => 'Entrega a trabajadores'],
    ['cod' => '10', 'desc' => 'Otros'],
];
@endphp

@section('content')
<div x-data="dispatchGuideForm()" x-init="init()" class="space-y-4">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Datos de la Guía</h3>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Serie</label>
                            <select x-model="form.serie" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                @foreach($series as $s)
                                    <option value="{{ $s }}">{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Número</label>
                            <input x-model="form.number" type="text" placeholder="0001" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha de emisión</label>
                            <input x-model="form.date" type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha de traslado</label>
                            <input x-model="form.transfer_date" type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Motivo de traslado</label>
                            <select x-model="form.transfer_reason" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="">Seleccionar motivo</option>
                                @foreach($motivos as $m)
                                    <option value="{{ $m['cod'] }}">{{ $m['desc'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Número de comprobante</label>
                            <input x-model="form.invoice_reference" type="text" placeholder="F001-000001" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Remitente</h3>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Cliente / Remitente</label>
                            <select x-model="form.sender_id" @change="onSenderChange()" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="">Seleccionar</option>
                                @foreach($clientes as $c)
                                    <option value="{{ $c->id }}" data-nombre="{{ $c->nombre }}" data-documento="{{ $c->documento }}" data-tipo="{{ $c->tipo }}" data-direccion="{{ $c->direccion }}">{{ $c->nombre }} - {{ $c->documento }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Documento</label>
                            <div class="p-2.5 bg-surface-50 rounded-lg text-sm text-surface-600">
                                <span x-text="senderInfo.tipo + ': ' + senderInfo.documento"></span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Dirección de partida</label>
                        <input x-model="form.sender_address" type="text" placeholder="Dirección de recogida" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Ubigeo</label>
                            <input x-model="form.sender_ubigeo" type="text" placeholder="150101" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Punto de partida</label>
                            <input x-model="form.sender_location" type="text" placeholder="Nombre de la tienda/almacén" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Destinatario</h3>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Destinatario</label>
                            <select x-model="form.receiver_id" @change="onReceiverChange()" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="">Seleccionar</option>
                                @foreach($destinatarios as $d)
                                    <option value="{{ $d->id }}" data-nombre="{{ $d->nombre }}" data-documento="{{ $d->documento }}" data-tipo="{{ $d->tipo }}" data-direccion="{{ $d->direccion }}">{{ $d->nombre }} - {{ $d->documento }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Documento</label>
                            <div class="p-2.5 bg-surface-50 rounded-lg text-sm text-surface-600">
                                <span x-text="receiverInfo.tipo + ': ' + receiverInfo.documento"></span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Dirección de llegada</label>
                        <input x-model="form.receiver_address" type="text" placeholder="Dirección de entrega" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Ubigeo</label>
                            <input x-model="form.receiver_ubigeo" type="text" placeholder="150101" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Punto de llegada</label>
                            <input x-model="form.receiver_location" type="text" placeholder="Nombre del destino" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Transportista</h3>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Transportista</label>
                            <select x-model="form.carrier_id" @change="onCarrierChange()" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="">Seleccionar transportista</option>
                                @foreach($transportistas as $t)
                                    <option value="{{ $t->id }}" data-nombre="{{ $t->nombre }}" data-documento="{{ $t->documento }}" data-tipo="{{ $t->tipo }}" 
                                        @isset($t->placa) data-placa="{{ $t->placa }}" data-marca="{{ $t->marca }}" data-modelo="{{ $t->modelo }}" @endisset
                                        @isset($t->licencia) data-licencia="{{ $t->licencia }}" @endisset
                                    >{{ $t->nombre }} - {{ $t->documento }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Documento</label>
                            <div class="p-2.5 bg-surface-50 rounded-lg text-sm text-surface-600">
                                <span x-text="carrierInfo.tipo + ': ' + carrierInfo.documento"></span>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Placa</label>
                            <input x-model="form.vehicle_plate" type="text" placeholder="ABC-123" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Marca / Modelo</label>
                            <input x-model="form.vehicle_brand" type="text" placeholder="Toyota Hilux" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Licencia</label>
                            <input x-model="form.driver_license" type="text" placeholder="CD-123456" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100 flex items-center justify-between">
                    <h3 class="font-semibold text-surface-800">Detalle de Bienes</h3>
                    <x-btn variant="outline" size="sm" @click="addItem()">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Agregar producto
                    </x-btn>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-50 text-surface-600">
                            <tr>
                                <th class="px-3 py-2 text-left font-medium">Producto</th>
                                <th class="px-3 py-2 text-left font-medium w-24">Código</th>
                                <th class="px-3 py-2 text-left font-medium">Descripción</th>
                                <th class="px-3 py-2 text-center font-medium w-20">Und.</th>
                                <th class="px-3 py-2 text-center font-medium w-20">Cant.</th>
                                <th class="px-3 py-2 text-right font-medium w-24">Peso (kg)</th>
                                <th class="px-3 py-2 w-10"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in form.items" :key="index">
                                <tr class="border-t border-surface-100 hover:bg-surface-50/50">
                                    <td class="p-2">
                                        <select x-model="item.product_id" @change="onProductChange(index)" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm focus:ring-1 focus:ring-primary-500/20 outline-none">
                                            <option value="">Seleccionar</option>
                                            @foreach($productos as $p)
                                                <option value="{{ $p->id }}" data-codigo="{{ $p->codigo }}" data-nombre="{{ $p->nombre }}" data-peso="{{ $p->peso }}" data-unidad="{{ $p->unidad }}">{{ $p->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-2">
                                        <input x-model="item.code" type="text" placeholder="Código" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm outline-none">
                                    </td>
                                    <td class="p-2">
                                        <input x-model="item.description" type="text" placeholder="Descripción" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm outline-none">
                                    </td>
                                    <td class="p-2">
                                        <input x-model="item.unit" type="text" placeholder="UND" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm text-center outline-none">
                                    </td>
                                    <td class="p-2">
                                        <input x-model="item.quantity" @input="calculateWeight(index)" type="number" min="1" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm text-center outline-none">
                                    </td>
                                    <td class="p-2">
                                        <input x-model="item.weight" @input="calculateWeight(index)" type="number" step="0.01" placeholder="0.00" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm text-right outline-none">
                                    </td>
                                    <td class="p-2 text-center">
                                        <button @click="removeItem(index)" class="p-1 text-surface-400 hover:text-danger-500 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="form.items.length === 0">
                                <td colspan="7" class="p-8 text-center text-surface-400">
                                    No hay productos agregados. Haga clic en "Agregar producto" para comenzar.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-surface-100 bg-surface-50/50">
                    <div class="flex justify-end gap-8 text-sm">
                        <div class="text-right">
                            <span class="text-surface-500">Total unidades:</span>
                            <span class="ml-2 font-medium text-surface-700" x-text="totalQuantity"></span>
                        </div>
                        <div class="text-right">
                            <span class="text-surface-500">Peso total:</span>
                            <span class="ml-2 font-medium text-surface-700" x-text="totalWeight + ' kg'"></span>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>

        <div class="space-y-4">
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Acciones</h3>
                </div>
                <div class="p-4 space-y-2">
                    <x-btn variant="primary" size="sm" class="w-full" @click="submitForm()">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        Guardar Guía
                    </x-btn>
                    <x-btn variant="outline" size="sm" class="w-full">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        Vista Previa
                    </x-btn>
                    <x-btn variant="outline" size="sm" class="w-full" href="{{ route('sales.dispatch-guides.index') }}">
                        Cancelar
                    </x-btn>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Ayuda</h3>
                </div>
                <div class="p-4 space-y-3 text-sm text-surface-600">
                    <p>La guía de remisión es un documento que sustenta el traslado de bienes.</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Complete los datos del remitente</li>
                        <li>Ingrese los datos del destinatario</li>
                        <li>Seleccione el transportista</li>
                        <li>Agregue los productos a transportar</li>
                    </ul>
                </div>
            </x-card>
        </div>
    </div>
</div>

<script>
function dispatchGuideForm() {
    return {
        form: {
            serie: 'T001',
            number: '',
            date: new Date().toISOString().split('T')[0],
            transfer_date: new Date().toISOString().split('T')[0],
            transfer_reason: '',
            invoice_reference: '',
            sender_id: '',
            sender_address: '',
            sender_ubigeo: '',
            sender_location: '',
            receiver_id: '',
            receiver_address: '',
            receiver_ubigeo: '',
            receiver_location: '',
            carrier_id: '',
            vehicle_plate: '',
            vehicle_brand: '',
            driver_license: '',
            items: []
        },
        senderInfo: { nombre: '', documento: '', tipo: '', direccion: '' },
        receiverInfo: { nombre: '', documento: '', tipo: '', direccion: '' },
        carrierInfo: { nombre: '', documento: '', tipo: '' },
        init() {
            this.generateNumber();
            this.addItem();
        },
        generateNumber() {
            this.form.number = String(Math.floor(Math.random() * 9000) + 1000);
        },
        addItem() {
            this.form.items.push({
                product_id: '',
                code: '',
                description: '',
                unit: 'UND',
                quantity: 1,
                weight: 0
            });
        },
        removeItem(index) {
            this.form.items.splice(index, 1);
        },
        onSenderChange() {
            const select = document.querySelector('select[x-model="form.sender_id"]');
            const option = select?.selectedOptions[0];
            if (option && option.value) {
                this.senderInfo = {
                    nombre: option.dataset.nombre || '',
                    documento: option.dataset.documento || '',
                    tipo: option.dataset.tipo || '',
                    direccion: option.dataset.direccion || ''
                };
                this.form.sender_address = option.dataset.direccion || '';
            } else {
                this.senderInfo = { nombre: '', documento: '', tipo: '', direccion: '' };
            }
        },
        onReceiverChange() {
            const select = document.querySelector('select[x-model="form.receiver_id"]');
            const option = select?.selectedOptions[0];
            if (option && option.value) {
                this.receiverInfo = {
                    nombre: option.dataset.nombre || '',
                    documento: option.dataset.documento || '',
                    tipo: option.dataset.tipo || '',
                    direccion: option.dataset.direccion || ''
                };
                this.form.receiver_address = option.dataset.direccion || '';
            } else {
                this.receiverInfo = { nombre: '', documento: '', tipo: '', direccion: '' };
            }
        },
        onCarrierChange() {
            const select = document.querySelector('select[x-model="form.carrier_id"]');
            const option = select?.selectedOptions[0];
            if (option && option.value) {
                this.carrierInfo = {
                    nombre: option.dataset.nombre || '',
                    documento: option.dataset.documento || '',
                    tipo: option.dataset.tipo || ''
                };
                this.form.vehicle_plate = option.dataset.placa || '';
                this.form.vehicle_brand = option.dataset.marca ? option.dataset.marca + ' ' + option.dataset.modelo : '';
                this.form.driver_license = option.dataset.licencia || '';
            } else {
                this.carrierInfo = { nombre: '', documento: '', tipo: '' };
            }
        },
        onProductChange(index) {
            const select = document.querySelectorAll('select[x-model="form.items[' + index + '].product_id"]');
            const option = select[0]?.selectedOptions[0];
            if (option && option.value) {
                this.form.items[index].code = option.dataset.codigo || '';
                this.form.items[index].description = option.dataset.nombre || '';
                this.form.items[index].unit = option.dataset.unidad || 'UND';
                this.form.items[index].weight = parseFloat(option.dataset.peso) || 0;
            }
        },
        calculateWeight(index) {
        },
        get totalQuantity() {
            return this.form.items.reduce((sum, item) => sum + (parseInt(item.quantity) || 0), 0);
        },
        get totalWeight() {
            return this.form.items.reduce((sum, item) => sum + ((parseFloat(item.weight) || 0) * (parseInt(item.quantity) || 0)), 0).toFixed(2);
        },
        submitForm() {
            console.log('Dispatch Guide:', this.form);
            window.location.href = '{{ route("sales.dispatch-guides.index") }}';
        }
    }
}
</script>
@endsection
