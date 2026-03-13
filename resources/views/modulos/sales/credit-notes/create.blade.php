@extends('layouts.app')

@section('title', 'Nueva Nota de Crédito')

@section('page-header')
    <x-page-header title="Nueva Nota de Crédito" description="Crear nota de crédito para devolución o ajuste">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('sales.credit-notes.index') }}">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" @click="$dispatch('open-modal-credit-note')">Guardar Nota de Crédito</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$series = ['F001', 'F002', 'FC01', 'FC02', 'B001', 'B002', 'BC01'];
$clientes = [
    (object)['id' => 1, 'nombre' => 'Comercial Andina S.A.C.', 'documento' => '20123456789', 'tipo' => 'RUC'],
    (object)['id' => 2, 'nombre' => 'Constructora Norte S.A.C.', 'documento' => '20123456790', 'tipo' => 'RUC'],
    (object)['id' => 3, 'nombre' => 'Tech Solutions S.A.', 'documento' => '10456789234', 'tipo' => 'DNI'],
];
$productos = [
    (object)['id' => 1, 'codigo' => 'PROD-001', 'nombre' => 'Laptop Dell Inspiron 15', 'precio' => 2500.00, 'igv' => true],
    (object)['id' => 2, 'codigo' => 'PROD-002', 'nombre' => 'Mouse Inalámbrico', 'precio' => 89.00, 'igv' => true],
    (object)['id' => 3, 'codigo' => 'PROD-003', 'nombre' => 'Teclado Mecánico', 'precio' => 350.00, 'igv' => true],
];
$motivos = [
    ['cod' => '01', 'desc' => 'Anulación de la operación'],
    ['cod' => '02', 'desc' => 'Anulación por error en el RUC'],
    ['cod' => '03', 'desc' => 'Corrección por error en la descripción'],
    ['cod' => '04', 'desc' => 'Descuento global'],
    ['cod' => '05', 'desc' => 'Descuento por ítem'],
    ['cod' => '06', 'desc' => 'Devolución de Ítem(es)'],
    ['cod' => 'desc', 'desc' => 'Devolución total'],
    ['cod' => '08', 'desc' => 'Bonificación'],
    ['cod' => '09', 'desc' => 'Disminución en el valor'],
    ['cod' => '10', 'desc' => 'Otros conceptos'],
];
$cuentas = [
    ['id' => 'bcp', 'nombre' => 'BCP', 'moneda' => 'Soles'],
    ['id' => 'bbva', 'nombre' => 'BBVA', 'moneda' => 'Soles'],
    ['id' => 'caja', 'nombre' => 'Caja', 'moneda' => 'Soles'],
];
@endphp

@section('content')
<div x-data="creditNoteForm()" x-init="init()" class="space-y-4">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Datos de Referencia</h3>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Tipo documento origen</label>
                            <select x-model="form.document_type" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="factura">Factura</option>
                                <option value="boleta">Boleta de venta</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Serie</label>
                            <select x-model="form.serie" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                @foreach($series as $s)
                                    <option value="{{ $s }}">{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Número Referencia</label>
                            <input x-model="form.reference_number" type="text" placeholder="0001" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha</label>
                            <input x-model="form.date" type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Cliente</label>
                            <div class="relative">
                                <select x-model="form.client_id" @change="onClientChange()" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                    <option value="">Seleccionar cliente</option>
                                    @foreach($clientes as $c)
                                        <option value="{{ $c->id }}" data-nombre="{{ $c->nombre }}" data-documento="{{ $c->documento }}" data-tipo="{{ $c->tipo }}">{{ $c->nombre }} - {{ $c->documento }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div x-show="form.client_id" class="mt-2 p-2 bg-surface-50 rounded-lg text-sm">
                                <span class="text-surface-600" x-text="clientInfo.tipo + ': ' + clientInfo.documento"></span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Tipo de nota de crédito</label>
                            <select x-model="form.credit_note_type" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="">Seleccionar motivo</option>
                                @foreach($motivos as $m)
                                    <option value="{{ $m['cod'] }}">{{ $m['desc'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Moneda</label>
                            <select x-model="form.currency" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="PEN">Soles (S/)</option>
                                <option value="USD">Dólares (USD)</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Más opciones</label>
                            <button @click="showAdvanced = !showAdvanced" class="text-sm text-primary-600 hover:text-primary-700 flex items-center gap-1">
                                <span x-text="showAdvanced ? 'Ocultar' : 'Mostrar'"></span>
                                <svg class="w-4 h-4 transition-transform" :class="showAdvanced ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                        </div>
                    </div>
                    <div x-show="showAdvanced" x-collapse class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Motivo</label>
                            <textarea x-model="form.motive" rows="2" placeholder="Razón técnica o comercial del ajuste" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Notas</label>
                            <textarea x-model="form.notes" rows="2" placeholder="Comentarios adicionales internos" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none"></textarea>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100 flex items-center justify-between">
                    <h3 class="font-semibold text-surface-800">Detalle de Ítems</h3>
                    <x-btn variant="outline" size="sm" @click="addItem()">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Agregar línea
                    </x-btn>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-50 text-surface-600">
                            <tr>
                                <th class="px-3 py-2 text-left font-medium">Item</th>
                                <th class="px-3 py-2 text-left font-medium w-24">Código</th>
                                <th class="px-3 py-2 text-left font-medium w-32">Descripción</th>
                                <th class="px-3 py-2 text-right font-medium w-24">Precio</th>
                                <th class="px-3 py-2 text-center font-medium w-20">Cant.</th>
                                <th class="px-3 py-2 text-center font-medium w-20">Dto %</th>
                                <th class="px-3 py-2 text-left font-medium w-28">Impuesto</th>
                                <th class="px-3 py-2 text-right font-medium w-24">Total</th>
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
                                                <option value="{{ $p->id }}" data-codigo="{{ $p->codigo }}" data-nombre="{{ $p->nombre }}" data-precio="{{ $p->precio }}" data-igv="{{ $p->igv ? 1 : 0 }}">{{ $p->nombre }}</option>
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
                                        <input x-model="item.price" @input="calculateItemTotal(index)" type="number" step="0.01" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm text-right outline-none">
                                    </td>
                                    <td class="p-2">
                                        <input x-model="item.quantity" @input="calculateItemTotal(index)" type="number" min="1" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm text-center outline-none">
                                    </td>
                                    <td class="p-2">
                                        <input x-model="item.discount" @input="calculateItemTotal(index)" type="number" min="0" max="100" placeholder="0" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm text-center outline-none">
                                    </td>
                                    <td class="p-2">
                                        <select x-model="item.tax" @change="calculateItemTotal(index)" class="w-full rounded border border-surface-200 px-2 py-1.5 text-sm outline-none">
                                            <option value="igv">IGV 18%</option>
                                            <option value="exonerado">Exonerado</option>
                                            <option value="inafecto">Inafecto</option>
                                        </select>
                                    </td>
                                    <td class="p-2 text-right font-medium text-surface-800">
                                        <span x-text="formatCurrency(item.total)"></span>
                                    </td>
                                    <td class="p-2 text-center">
                                        <button @click="removeItem(index)" class="p-1 text-surface-400 hover:text-danger-500 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="form.items.length === 0">
                                <td colspan="9" class="p-8 text-center text-surface-400">
                                    No hay ítems agregados. Haga clic en "Agregar línea" para comenzar.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <div class="flex gap-4">
                        <button @click="activeTab = 'refund'" :class="activeTab === 'refund' ? 'text-primary-600 border-primary-500' : 'text-surface-500 border-transparent'" class="pb-3 px-1 border-b-2 font-medium text-sm transition-colors">
                            Hay devolución de dinero
                        </button>
                        <button @click="activeTab = 'credit'" :class="activeTab === 'credit' ? 'text-primary-600 border-primary-500' : 'text-surface-500 border-transparent'" class="pb-3 px-1 border-b-2 font-medium text-sm transition-colors">
                            Crédito a facturas
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <div x-show="activeTab === 'refund'" class="space-y-4">
                        <div class="flex items-center gap-2 mb-4">
                            <input x-model="form.has_refund" type="checkbox" id="has_refund" class="rounded border-surface-300 text-primary-500 focus:ring-primary-500">
                            <label for="has_refund" class="text-sm text-surface-700">Registrar devolución de dinero</label>
                        </div>
                        <div x-show="form.has_refund" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha</label>
                                    <input x-model="form.refund.date" type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Cuenta / Caja</label>
                                    <select x-model="form.refund.account" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                        <option value="">Seleccionar</option>
                                        @foreach($cuentas as $c)
                                            <option value="{{ $c['id'] }}">{{ $c['nombre'] }} - {{ $c['moneda'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Monto</label>
                                    <input x-model="form.refund.amount" type="number" step="0.01" placeholder="0.00" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-surface-700 mb-1.5">Observaciones</label>
                                <textarea x-model="form.refund.observations" rows="2" placeholder="Observaciones de la devolución" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none"></textarea>
                            </div>
                        </div>
                        <div x-show="form.has_refund" class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-surface-50 text-surface-600">
                                    <tr>
                                        <th class="px-3 py-2 text-left font-medium">Fecha</th>
                                        <th class="px-3 py-2 text-left font-medium">Cuenta</th>
                                        <th class="px-3 py-2 text-right font-medium">Monto</th>
                                        <th class="px-3 py-2 text-left font-medium">Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-t border-surface-100">
                                        <td class="px-3 py-2" x-text="form.refund.date || '-'"></td>
                                        <td class="px-3 py-2" x-text="form.refund.account || '-'"></td>
                                        <td class="px-3 py-2 text-right font-medium" x-text="formatCurrency(form.refund.amount || 0)"></td>
                                        <td class="px-3 py-2 text-surface-600" x-text="form.refund.observations || '-'"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div x-show="activeTab === 'credit'" class="space-y-4">
                        <div class="flex items-center gap-2 mb-4">
                            <input x-model="form.has_credit" type="checkbox" id="has_credit" class="rounded border-surface-300 text-primary-500 focus:ring-primary-500">
                            <label for="has_credit" class="text-sm text-surface-700">Aplicar crédito a facturas pendientes</label>
                        </div>
                        <div x-show="form.has_credit" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Factura a aplicar</label>
                                    <select class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                        <option value="">Seleccionar factura</option>
                                        <option>F001-000125 - Comercial Andina S.A.C. (S/ 500.00)</option>
                                        <option>F001-000126 - Tech Solutions S.A. (S/ 1,200.00)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Monto a aplicar</label>
                                    <input type="number" step="0.01" placeholder="0.00" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                </div>
                            </div>
                        </div>
                        <div x-show="form.has_credit" class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-surface-50 text-surface-600">
                                    <tr>
                                        <th class="px-3 py-2 text-left font-medium">Factura</th>
                                        <th class="px-3 py-2 text-right font-medium">Monto Pendiente</th>
                                        <th class="px-3 py-2 text-right font-medium">Monto Aplicado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-t border-surface-100">
                                        <td class="px-3 py-2">-</td>
                                        <td class="px-3 py-2 text-right">-</td>
                                        <td class="px-3 py-2 text-right">-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>

        <div class="space-y-4">
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Resumen</h3>
                </div>
                <div class="p-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">Subtotal</span>
                        <span class="text-surface-700 font-medium" x-text="formatCurrency(subtotal)"></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">IGV (18%)</span>
                        <span class="text-surface-700 font-medium" x-text="formatCurrency(igv)"></span>
                    </div>
                    <div class="border-t border-surface-200 pt-3 flex justify-between">
                        <span class="font-semibold text-surface-800">Total</span>
                        <span class="text-xl font-bold text-primary-600" x-text="formatCurrency(total)"></span>
                    </div>
                    <div x-show="form.has_refund" class="pt-3 border-t border-surface-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-surface-500">Devolución</span>
                            <span class="text-danger-600 font-medium" x-text="'-' + formatCurrency(form.refund.amount || 0)"></span>
                        </div>
                        <div class="flex justify-between text-sm mt-1">
                            <span class="font-medium text-surface-700">Neto a favor</span>
                            <span class="font-bold text-green-600" x-text="formatCurrency(total - (form.refund.amount || 0))"></span>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <h3 class="font-semibold text-surface-800">Acciones</h3>
                </div>
                <div class="p-4 space-y-2">
                    <x-btn variant="primary" size="sm" class="w-full" @click="submitForm()">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        Guardar Nota de Crédito
                    </x-btn>
                    <x-btn variant="outline" size="sm" class="w-full">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        Vista Previa
                    </x-btn>
                    <x-btn variant="outline" size="sm" class="w-full" href="{{ route('sales.credit-notes.index') }}">
                        Cancelar
                    </x-btn>
                </div>
            </x-card>
        </div>
    </div>
</div>

<script>
function creditNoteForm() {
    return {
        activeTab: 'refund',
        showAdvanced: false,
        form: {
            document_type: 'factura',
            serie: 'F001',
            reference_number: '',
            date: new Date().toISOString().split('T')[0],
            client_id: '',
            credit_note_type: '',
            currency: 'PEN',
            motive: '',
            notes: '',
            items: [],
            has_refund: false,
            refund: {
                date: new Date().toISOString().split('T')[0],
                account: '',
                amount: 0,
                observations: ''
            },
            has_credit: false
        },
        clientInfo: {
            nombre: '',
            documento: '',
            tipo: ''
        },
        init() {
            this.addItem();
        },
        addItem() {
            this.form.items.push({
                product_id: '',
                code: '',
                description: '',
                price: 0,
                quantity: 1,
                discount: 0,
                tax: 'igv',
                total: 0
            });
        },
        removeItem(index) {
            this.form.items.splice(index, 1);
        },
        onClientChange() {
            const select = document.querySelector('select[x-model="form.client_id"]');
            const option = select?.selectedOptions[0];
            if (option && option.value) {
                this.clientInfo = {
                    nombre: option.dataset.nombre || '',
                    documento: option.dataset.documento || '',
                    tipo: option.dataset.tipo || ''
                };
            } else {
                this.clientInfo = { nombre: '', documento: '', tipo: '' };
            }
        },
        onProductChange(index) {
            const select = document.querySelectorAll('select[x-model="form.items[' + index + '].product_id"]');
            const option = select[0]?.selectedOptions[0];
            if (option && option.value) {
                this.form.items[index].code = option.dataset.codigo || '';
                this.form.items[index].description = option.dataset.nombre || '';
                this.form.items[index].price = parseFloat(option.dataset.precio) || 0;
                this.form.items[index].tax = option.dataset.igv === '1' ? 'igv' : 'exonerado';
                this.calculateItemTotal(index);
            }
        },
        calculateItemTotal(index) {
            const item = this.form.items[index];
            const subtotal = (parseFloat(item.price) || 0) * (parseInt(item.quantity) || 1);
            const discount = subtotal * ((parseFloat(item.discount) || 0) / 100);
            const base = subtotal - discount;
            
            let taxRate = 0;
            if (item.tax === 'igv') {
                taxRate = 0.18;
            }
            
            item.total = base + (base * taxRate);
        },
        get subtotal() {
            return this.form.items.reduce((sum, item) => {
                const base = (parseFloat(item.price) || 0) * (parseInt(item.quantity) || 1);
                const discount = base * ((parseFloat(item.discount) || 0) / 100);
                return sum + (base - discount);
            }, 0);
        },
        get igv() {
            const igvItems = this.form.items.filter(item => item.tax === 'igv');
            return igvItems.reduce((sum, item) => {
                const base = (parseFloat(item.price) || 0) * (parseInt(item.quantity) || 1);
                const discount = base * ((parseFloat(item.discount) || 0) / 100);
                return sum + ((base - discount) * 0.18);
            }, 0);
        },
        get total() {
            return this.subtotal + this.igv;
        },
        formatCurrency(value) {
            const currency = this.form.currency === 'PEN' ? 'S/' : '$';
            return currency + ' ' + parseFloat(value || 0).toFixed(2);
        },
        submitForm() {
            console.log('Credit Note:', this.form);
            window.location.href = '{{ route("sales.credit-notes.index") }}';
        }
    }
}
</script>
@endsection
