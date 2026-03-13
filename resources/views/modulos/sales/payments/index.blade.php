@extends('layouts.app')
@section('title', 'Pagos Recibidos')
@section('page-header')
    <x-page-header title="Pagos Recibidos" description="Historial de pagos recibidos">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-payment')">Registrar Pago</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$ventas = [
    (object)['id' => 1, 'numero' => 'F001-000124', 'cliente' => 'Comercial Andina S.A.C.', 'monto' => 1250.00, 'saldo' => 0],
    (object)['id' => 2, 'numero' => 'F001-000123', 'cliente' => 'Constructora Norte S.A.C.', 'monto' => 3200.00, 'saldo' => 800.00],
    (object)['id' => 3, 'numero' => 'B001-000089', 'cliente' => 'Tech Solutions S.A.', 'monto' => 450.00, 'saldo' => 0],
];
$cuentas = [
    ['id' => 'bcp', 'nombre' => 'BCP', 'moneda' => 'Soles', 'numero' => '••••4521'],
    ['id' => 'bbva', 'nombre' => 'BBVA', 'moneda' => 'Soles', 'numero' => '••••7823'],
    ['id' => 'interbank', 'nombre' => 'Interbank', 'moneda' => 'Soles', 'numero' => '••••9156'],
    ['id' => 'scotia', 'nombre' => 'Scotiabank', 'moneda' => 'Soles', 'numero' => '••••3344'],
];
@endphp

@section('content')
    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <input type="text" placeholder="Buscar pago..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <input type="date" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                <input type="date" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
            </div>
        </div>
        <x-table :headers="[
            ['label' => 'N° Pago'],
            ['label' => 'Cliente'],
            ['label' => 'Factura'],
            ['label' => 'Método'],
            ['label' => 'Fecha'],
            ['label' => 'Monto', 'class' => 'text-right'],
            ['label' => '', 'class' => 'w-20']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">PAG-0001</td>
                <td class="px-4 py-3.5 text-surface-600">Comercial Andina S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">F001-000124</td>
                <td class="px-4 py-3.5"><x-badge text="Transferencia" color="default" /></td>
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-green-600">S/ 1,250.00</td>
                <td class="px-4 py-3.5 text-right">
                    <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.943 9.268 2.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">PAG-0002</td>
                <td class="px-4 py-3.5 text-surface-600">Constructora Norte S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">F001-000123</td>
                <td class="px-4 py-3.5"><x-badge text="Depósito" color="info" /></td>
                <td class="px-4 py-3.5 text-surface-600">09/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-green-600">S/ 3,200.00</td>
                <td class="px-4 py-3.5 text-right">
                    <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">PAG-0003</td>
                <td class="px-4 py-3.5 text-surface-600">Tech Solutions S.A.</td>
                <td class="px-4 py-3.5 text-surface-600">B001-000089</td>
                <td class="px-4 py-3.5"><x-badge text="Efectivo" color="success" /></td>
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-green-600">S/ 450.00</td>
                <td class="px-4 py-3.5 text-right">
                    <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                </td>
            </tr>
        </x-table>
        <div class="flex items-center justify-between px-4 py-3 border-t border-surface-100">
            <p class="text-sm text-surface-400">Mostrando <span class="font-medium text-surface-600">1</span> a <span class="font-medium text-surface-600">3</span> de <span class="font-medium text-surface-600">45</span></p>
            <div class="flex items-center gap-1">
                <button class="px-3 py-1.5 rounded-lg text-sm text-surface-400 cursor-not-allowed">Anterior</button>
                <button class="px-3 py-1.5 rounded-lg text-sm bg-primary-500 text-white font-medium">1</button>
                <button class="px-3 py-1.5 rounded-lg text-sm text-surface-600 hover:bg-surface-100">Siguiente</button>
            </div>
        </div>
    </x-card>

    <div x-data="paymentForm()" x-init="init()" x-on:open-modal-payment.window="openModal()">
        <x-modal id="payment" title="Registrar Pago Recibido" size="lg">
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input x-model="form.payment_number" name="payment_number" label="Número de Pago" placeholder="PAG-0001" required />
                    <x-input x-model="form.payment_date" name="payment_date" label="Fecha" type="date" required />
                </div>

                <div class="border-t border-surface-100 pt-4">
                    <h4 class="text-sm font-medium text-surface-700 mb-3">Asociar a Venta</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Venta / Factura</label>
                            <select x-model="form.sale_id" @change="onSaleChange()" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="">Seleccionar venta</option>
                                @foreach($ventas as $venta)
                                    <option value="{{ $venta->id }}" data-cliente="{{ $venta->cliente }}" data-numero="{{ $venta->numero }}" data-monto="{{ $venta->monto }}" data-saldo="{{ $venta->saldo }}">
                                        {{ $venta->numero }} - {{ $venta->cliente }} (S/ {{ number_format($venta->monto, 2) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <x-btn variant="outline" size="sm" class="w-full" @click="showSaleSearch = true">Buscar Venta</x-btn>
                        </div>
                    </div>
                    <div x-show="form.sale_id" class="mt-3 p-3 bg-surface-50 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-surface-700">Cliente: <span x-text="saleInfo.cliente"></span></p>
                                <p class="text-sm text-surface-600">Total: <span class="font-medium">S/ <span x-text="saleInfo.monto"></span></span></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-surface-600">Saldo pendiente</p>
                                <p class="text-lg font-bold text-warning-500">S/ <span x-text="saleInfo.saldo"></span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Cuenta Bancaria <span class="text-danger-500">*</span></label>
                        <select x-model="form.bank_account" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                            <option value="">Seleccionar cuenta</option>
                            @foreach($cuentas as $cuenta)
                                <option value="{{ $cuenta['id'] }}">{{ $cuenta['nombre'] }} - {{ $cuenta['moneda'] }} ({{ $cuenta['numero'] }})</option>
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
                            <option value="tarjeta">Tarjeta Débito/Crédito</option>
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
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Tipo de Transacción <span class="text-danger-500">*</span></label>
                        <select x-model="form.transaction_type" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                            <option value="">Seleccionar</option>
                            <option value="ingreso">Ingreso</option>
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
        function paymentForm() {
            return {
                showSaleSearch: false,
                form: {
                    payment_number: '',
                    payment_date: new Date().toISOString().split('T')[0],
                    sale_id: '',
                    bank_account: '',
                    payment_method: '',
                    currency: 'PEN',
                    transaction_type: '',
                    amount: '',
                    reference: '',
                    note: ''
                },
                saleInfo: {
                    cliente: '',
                    numero: '',
                    monto: '',
                    saldo: ''
                },
                init() {
                    this.generatePaymentNumber();
                },
                generatePaymentNumber() {
                    const num = String(Math.floor(Math.random() * 9000) + 1000);
                    this.form.payment_number = 'PAG-' + num;
                },
                openModal() {
                    this.generatePaymentNumber();
                    this.resetForm();
                    const modal = document.getElementById('payment');
                    if (modal) {
                        modal.__x.$data.show = true;
                    }
                },
                closeModal() {
                    const modal = document.getElementById('payment');
                    if (modal) {
                        modal.__x.$data.show = false;
                    }
                },
                onSaleChange() {
                    const select = document.querySelector('select[name="sale_id"]');
                    const option = select?.selectedOptions[0];
                    if (option && option.value) {
                        this.saleInfo = {
                            cliente: option.dataset.cliente || '',
                            numero: option.dataset.numero || '',
                            monto: option.dataset.monto || '0',
                            saldo: option.dataset.saldo || '0'
                        };
                        this.form.amount = option.dataset.saldo || option.dataset.monto;
                    } else {
                        this.saleInfo = { cliente: '', numero: '', monto: '', saldo: '' };
                        this.form.amount = '';
                    }
                },
                resetForm() {
                    this.form = {
                        payment_number: this.form.payment_number,
                        payment_date: new Date().toISOString().split('T')[0],
                        sale_id: '',
                        bank_account: '',
                        payment_method: '',
                        currency: 'PEN',
                        transaction_type: '',
                        amount: '',
                        reference: '',
                        note: ''
                    };
                    this.saleInfo = { cliente: '', numero: '', monto: '', saldo: '' };
                },
                submitForm() {
                    console.log('Form submitted:', this.form);
                    this.closeModal();
                }
            }
        }
    </script>
@endsection
