@extends('layouts.app')
@section('title', 'Pagos a Proveedores')
@section('page-header')
    <x-page-header title="Pagos a Proveedores" description="Historial de pagos a proveedores">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-supplier-payment')">Registrar Pago</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$proveedores = [
    (object)['id' => 1, 'nombre' => 'Proveedores del Norte S.A.C.', 'documento' => '20123456789'],
    (object)['id' => 2, 'nombre' => 'Ferretería Industrial E.I.R.L.', 'documento' => '10456789123'],
    (object)['id' => 3, 'nombre' => 'Distribuciones Lima S.A.C.', 'documento' => '20123456790'],
];
$facturas = [
    (object)['id' => 1, 'numero' => 'FC-000045', 'proveedor' => 'Proveedores del Norte S.A.C.', 'monto' => 2800.00, 'saldo' => 0],
    (object)['id' => 2, 'numero' => 'FC-000044', 'proveedor' => 'Ferretería Industrial E.I.R.L.', 'monto' => 1450.00, 'saldo' => 450.00],
    (object)['id' => 3, 'numero' => 'FC-000043', 'proveedor' => 'Distribuciones Lima S.A.C.', 'monto' => 3200.00, 'saldo' => 1200.00],
];
$cuentas = [
    ['id' => 'bcp', 'nombre' => 'BCP', 'moneda' => 'Soles', 'numero' => '••••4521'],
    ['id' => 'bbva', 'nombre' => 'BBVA', 'moneda' => 'Soles', 'numero' => '••••7823'],
    ['id' => 'caja', 'nombre' => 'Caja Chica', 'moneda' => 'Soles', 'numero' => ''],
];
@endphp

@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Número'],
            ['label' => 'Proveedor'],
            ['label' => 'Factura'],
            ['label' => 'Método'],
            ['label' => 'Fecha'],
            ['label' => 'Monto', 'class' => 'text-right'],
            ['label' => '', 'class' => 'w-20']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">PP-0001</td>
                <td class="px-4 py-3.5 text-surface-600">Proveedores del Norte S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">FC-000045</td>
                <td class="px-4 py-3.5"><x-badge text="Transferencia" color="default" /></td>
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-red-600">-S/ 2,800.00</td>
                <td class="px-4 py-3.5 text-right">
                    <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                </td>
            </tr>
        </x-table>
    </x-card>

    <div x-data="supplierPaymentForm()" x-init="init()" x-on:open-modal-supplier-payment.window="openModal()">
        <x-modal id="supplier-payment" title="Registrar Pago a Proveedor" size="lg">
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input x-model="form.payment_number" name="payment_number" label="Número de Pago" placeholder="PP-0001" required />
                    <x-input x-model="form.payment_date" name="payment_date" label="Fecha" type="date" required />
                </div>

                <div class="border-t border-surface-100 pt-4">
                    <h4 class="text-sm font-medium text-surface-700 mb-3">Asociar a Factura</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Factura / Comprobante</label>
                            <select x-model="form.invoice_id" @change="onInvoiceChange()" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="">Seleccionar factura</option>
                                @foreach($facturas as $f)
                                    <option value="{{ $f->id }}" data-proveedor="{{ $f->proveedor }}" data-numero="{{ $f->numero }}" data-monto="{{ $f->monto }}" data-saldo="{{ $f->saldo }}">
                                        {{ $f->numero }} - {{ $f->proveedor }} (S/ {{ number_format($f->monto, 2) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <x-btn variant="outline" size="sm" class="w-full">Buscar Factura</x-btn>
                        </div>
                    </div>
                    <div x-show="form.invoice_id" class="mt-3 p-3 bg-surface-50 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-surface-700">Proveedor: <span x-text="invoiceInfo.proveedor"></span></p>
                                <p class="text-sm text-surface-600">Total: <span class="font-medium">S/ <span x-text="invoiceInfo.monto"></span></span></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-surface-600">Saldo pendiente</p>
                                <p class="text-lg font-bold text-warning-500">S/ <span x-text="invoiceInfo.saldo"></span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Cuenta Bancaria <span class="text-danger-500">*</span></label>
                        <select x-model="form.bank_account" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                            <option value="">Seleccionar cuenta</option>
                            @foreach($cuentas as $c)
                                <option value="{{ $c['id'] }}">{{ $c['nombre'] }} - {{ $c['moneda'] }}{{ !empty($c['numero']) ? ' (' . $c['numero'] . ')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Método de Pago <span class="text-danger-500">*</span></label>
                        <select x-model="form.payment_method" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                            <option value="">Seleccionar</option>
                            <option value="transferencia">Transferencia</option>
                            <option value="deposito">Depósito</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="cheque">Cheque</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Moneda <span class="text-danger-500">*</span></label>
                        <select x-model="form.currency" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                            <option value="PEN">Soles (S/)</option>
                            <option value="USD">Dólares (USD)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Tipo de Movimiento</label>
                        <select x-model="form.movement_type" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                            <option value="egreso">Egreso</option>
                            <option value="anticipo">Anticipo</option>
                            <option value="cancelacion">Cancelación total</option>
                            <option value="parcial">Pago parcial</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input x-model="form.amount" name="amount" label="Monto" type="number" step="0.01" placeholder="0.00" required />
                    <x-input x-model="form.reference" name="reference" label="Número de Operación" placeholder="N° de operación/transacción" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Nota</label>
                    <textarea x-model="form.note" name="note" rows="2" placeholder="Observaciones adicionales..." class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none"></textarea>
                </div>
            </div>
            <x-slot:footer>
                <x-btn variant="outline" size="sm" @click="closeModal()">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" @click="submitForm()">Registrar Pago</x-btn>
            </x-slot:footer>
        </x-modal>
    </div>

    <script>
        function supplierPaymentForm() {
            return {
                form: {
                    payment_number: '',
                    payment_date: new Date().toISOString().split('T')[0],
                    invoice_id: '',
                    bank_account: '',
                    payment_method: '',
                    currency: 'PEN',
                    movement_type: 'egreso',
                    amount: '',
                    reference: '',
                    note: ''
                },
                invoiceInfo: {
                    proveedor: '',
                    numero: '',
                    monto: '',
                    saldo: ''
                },
                init() {
                    this.generatePaymentNumber();
                },
                generatePaymentNumber() {
                    const num = String(Math.floor(Math.random() * 9000) + 1000);
                    this.form.payment_number = 'PP-' + num;
                },
                openModal() {
                    this.generatePaymentNumber();
                    this.resetForm();
                    const modal = document.getElementById('supplier-payment');
                    if (modal) {
                        modal.__x.$data.show = true;
                    }
                },
                closeModal() {
                    const modal = document.getElementById('supplier-payment');
                    if (modal) {
                        modal.__x.$data.show = false;
                    }
                },
                onInvoiceChange() {
                    const select = document.querySelector('select[x-model="form.invoice_id"]');
                    const option = select?.selectedOptions[0];
                    if (option && option.value) {
                        this.invoiceInfo = {
                            proveedor: option.dataset.proveedor || '',
                            numero: option.dataset.numero || '',
                            monto: option.dataset.monto || '0',
                            saldo: option.dataset.saldo || '0'
                        };
                        this.form.amount = option.dataset.saldo || option.dataset.monto;
                    } else {
                        this.invoiceInfo = { proveedor: '', numero: '', monto: '', saldo: '' };
                        this.form.amount = '';
                    }
                },
                resetForm() {
                    this.form = {
                        payment_number: this.form.payment_number,
                        payment_date: new Date().toISOString().split('T')[0],
                        invoice_id: '',
                        bank_account: '',
                        payment_method: '',
                        currency: 'PEN',
                        movement_type: 'egreso',
                        amount: '',
                        reference: '',
                        note: ''
                    };
                    this.invoiceInfo = { proveedor: '', numero: '', monto: '', saldo: '' };
                },
                submitForm() {
                    console.log('Supplier Payment:', this.form);
                    this.closeModal();
                }
            }
        }
    </script>
@endsection
