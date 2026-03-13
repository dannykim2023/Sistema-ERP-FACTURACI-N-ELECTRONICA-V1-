@extends('layouts.app')
@section('title', 'Pagos Recurrentes')
@section('page-header')
    <x-page-header title="Pagos Recurrentes" description="Pagos automáticos a proveedores">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-recurring-payment')">Nuevo Pago Recurrente</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$proveedores = [
    (object)['id' => 1, 'nombre' => 'Proveedores del Norte S.A.C.', 'documento' => '20123456789'],
    (object)['id' => 2, 'nombre' => 'Ferretería Industrial E.I.R.L.', 'documento' => '10456789123'],
    (object)['id' => 3, 'nombre' => 'Distribuciones Lima S.A.C.', 'documento' => '20123456790'],
];
$cuentas = [
    ['id' => 'bcp', 'nombre' => 'BCP', 'moneda' => 'Soles'],
    ['id' => 'bbva', 'nombre' => 'BBVA', 'moneda' => 'Soles'],
    ['id' => 'caja', 'nombre' => 'Caja Chica', 'moneda' => 'Soles'],
];
@endphp

@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Proveedor'],
            ['label' => 'Frecuencia'],
            ['label' => 'Monto'],
            ['label' => 'Próxima Fecha'],
            ['label' => 'Estado'],
            ['label' => '', 'class' => 'w-24']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-800 font-medium">Proveedores del Norte S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">Mensual</td>
                <td class="px-4 py-3.5 text-surface-800 font-semibold">S/ 2,500.00</td>
                <td class="px-4 py-3.5 text-surface-600">01/04/2026</td>
                <td class="px-4 py-3.5"><x-badge text="Activo" color="success" /></td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-amber-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></button>
                    </div>
                </td>
            </tr>
        </x-table>
    </x-card>

    <div x-data="recurringPaymentForm()" x-init="init()">
        <x-modal id="recurring-payment" title="Nuevo Pago Recurrente" size="lg">
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input x-model="form.name" name="name" label="Nombre del pago" placeholder="ej. Alquiler mensual" required />
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Proveedor <span class="text-danger-500">*</span></label>
                        <select x-model="form.supplier_id" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                            <option value="">Seleccionar proveedor</option>
                            @foreach($proveedores as $p)
                                <option value="{{ $p->id }}">{{ $p->nombre }} - {{ $p->documento }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="border-t border-surface-100 pt-4">
                    <h4 class="text-sm font-medium text-surface-700 mb-3">Frecuencia</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Frecuencia</label>
                            <select x-model="form.frequency" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="diario">Diario</option>
                                <option value="semanal">Semanal</option>
                                <option value="quincenal">Quincenal</option>
                                <option value="mensual">Mensual</option>
                                <option value="bimestral">Bimestral</option>
                                <option value="trimestral">Trimestral</option>
                                <option value="anual">Anual</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha de inicio</label>
                            <input x-model="form.start_date" type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha de fin</label>
                            <input x-model="form.end_date" type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Monto <span class="text-danger-500">*</span></label>
                        <input x-model="form.amount" type="number" step="0.01" placeholder="0.00" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Moneda <span class="text-danger-500">*</span></label>
                        <select x-model="form.currency" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                            <option value="PEN">Soles (S/)</option>
                            <option value="USD">Dólares (USD)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Cuenta de pago <span class="text-danger-500">*</span></label>
                        <select x-model="form.account" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                            <option value="">Seleccionar cuenta</option>
                            @foreach($cuentas as $c)
                                <option value="{{ $c['id'] }}">{{ $c['nombre'] }} - {{ $c['moneda'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Método de pago</label>
                        <select x-model="form.payment_method" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                            <option value="transferencia">Transferencia</option>
                            <option value="deposito">Depósito</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="cheque">Cheque</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Referencia / Descripción</label>
                    <textarea x-model="form.description" rows="2" placeholder="Descripción del pago recurrente..." class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none"></textarea>
                </div>

                <div class="flex items-center gap-2 p-3 bg-surface-50 rounded-lg">
                    <input x-model="form.auto_approve" type="checkbox" id="auto_approve" class="rounded border-surface-300 text-primary-500 focus:ring-primary-500">
                    <label for="auto_approve" class="text-sm text-surface-700">Aprobar automáticamente cuando se ejecute</label>
                </div>
            </div>
            <x-slot:footer>
                <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-recurring-payment')">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" @click="submitForm()">Crear Pago Recurrente</x-btn>
            </x-slot:footer>
        </x-modal>
    </div>

    <script>
        function recurringPaymentForm() {
            return {
                form: {
                    name: '',
                    supplier_id: '',
                    frequency: 'mensual',
                    start_date: new Date().toISOString().split('T')[0],
                    end_date: '',
                    amount: '',
                    currency: 'PEN',
                    account: '',
                    payment_method: 'transferencia',
                    description: '',
                    auto_approve: false
                },
                init() {
                },
                submitForm() {
                    console.log('Recurring Payment:', this.form);
                    $dispatch('close-modal-recurring-payment');
                }
            }
        }
    </script>
@endsection
