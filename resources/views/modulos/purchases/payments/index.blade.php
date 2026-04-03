@extends('layouts.app')

@section('title', 'Pagos a Proveedores')

@section('page-header')
    <x-page-header title="Egresos y Pagos" description="Gestiona los pagos realizados a tus proveedores y gastos operativos">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-supplier-payment')">Registrar Pago</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$search = $search ?? '';
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
$nextNumber = $nextNumber ?? '00001';
$proveedores = \App\Models\Contact::where('type', 'proveedor')->orderBy('name')->get();
$cuentas = \App\Models\BankAccount::orderBy('bank_name')->get();
if($cuentas->isEmpty()) {
    $cuentas = collect([['id' => 'caja', 'bank_name' => 'Caja Chica', 'currency' => 'PEN', 'account_number' => '']]);
}

$conceptTypes = [
    'factura' => 'Factura de Proveedor',
    'anticipo' => 'Anticipo a Proveedor',
    'gasto' => 'Gasto General',
    'personal' => 'Pago a Personal',
    'otros' => 'Otros',
];
@endphp

@section('content')
<div x-data="supplierPaymentModule()" 
     x-init="init()"
     x-on:open-modal-supplier-payment.window="initForm($event.detail)"
     x-on:confirm-delete.window="deletePayment()">

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Pagado" :value="'S/ ' . number_format($counts['total'], 2)" icon="banknotes" color="danger" />
        <x-widget title="Este Mes" :value="'S/ ' . number_format($counts['thisMonth'], 2)" icon="calendar" color="primary" />
        <x-widget title="Pagos realizados" :value="$counts['count']" icon="document-check" color="success" />
        <x-widget title="Cuentas por pagar" :value="'S/ ' . number_format($counts['pending'], 2)" icon="clock" color="warning" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="relative flex-1 max-w-sm">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" x-model="search" @keyup.enter="performSearch()" placeholder="Número de pago o proveedor..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
            <div class="flex items-center gap-2">
                <input type="date" x-model="dateFrom" class="rounded-xl border border-surface-200 px-3 py-2 text-sm bg-white outline-none">
                <span class="text-surface-400">—</span>
                <input type="date" x-model="dateTo" class="rounded-xl border border-surface-200 px-3 py-2 text-sm bg-white outline-none">
                <x-btn variant="primary" size="sm" @click="performSearch()" icon="magnifying-glass">Filtrar</x-btn>
            </div>
        </div>

        <x-table :headers="[
            ['label' => 'Número'],
            ['label' => 'Proveedor'],
            ['label' => 'Concepto / Documento'],
            ['label' => 'Método'],
            ['label' => 'Fecha'],
            ['label' => 'Monto', 'class' => 'text-right'],
            ['label' => 'Acciones', 'class' => 'w-28 text-right']
        ]" :paginator="$payments">
            @forelse($payments as $p)
                <tr class="hover:bg-surface-50/50 group transition-colors">
                    <td class="px-4 py-4 font-bold text-surface-900">{{ $p->number }}</td>
                    <td class="px-4 py-4">
                        <p class="text-sm font-semibold text-surface-800 leading-tight">{{ $p->contact->name }}</p>
                        <p class="text-[11px] text-surface-400 font-mono">{{ $p->contact->document_number }}</p>
                    </td>
                    <td class="px-4 py-4">
                        @if($p->payable)
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-primary-600 uppercase">{{ $p->concept_type }}</span>
                                <span class="text-xs text-surface-500">{{ $p->payable->series }}-{{ $p->payable->number }}</span>
                            </div>
                        @else
                            <x-badge :text="$conceptTypes[$p->concept_type] ?? $p->concept_type" color="default" size="sm" />
                        @endif
                    </td>
                    <td class="px-4 py-4"><x-badge :text="ucfirst($p->payment_method)" color="default" variant="outline" size="sm" /></td>
                    <td class="px-4 py-4 text-sm text-surface-500">{{ $p->payment_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-4 text-right">
                        <span class="text-sm font-black text-red-600">-S/ {{ number_format($p->amount, 2) }}</span>
                    </td>
                    <td class="px-4 py-4 text-right">
                        <div class="flex items-center justify-end gap-1 transition-opacity">
                            <a href="{{ route('purchases.supplier-payments.show', $p) }}" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-primary-600 transition-colors" title="Ver comprobante">
                                <x-icon name="eye" class="w-4 h-4" />
                            </a>
                            <button @click="$dispatch('open-modal-supplier-payment', { payment: {{ json_encode($p) }} })" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors" title="Editar">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </button>
                            <button @click="confirmDelete({{ $p->id }})" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors" title="Eliminar">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center text-surface-400 italic">No hay registros de pagos que coincidan con la búsqueda.</td>
                </tr>
            @endforelse
        </x-table>
    </x-card>

    {{-- MODAL REGISTRO --}}
    <x-modal id="supplier-payment" title="Gestión de Pago" size="lg">
        <form @submit.prevent="submitForm">
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <x-input x-model="form.payment_number" label="Número de Comprobante" readonly class="bg-surface-50 font-bold" />
                    <x-input x-model="form.payment_date" type="date" label="Fecha de Pago" required />
                </div>

                <div class="p-5 bg-surface-50 rounded-2xl border border-surface-200">
                    <h4 class="text-xs font-bold text-surface-500 uppercase tracking-widest mb-4">Información del Beneficiario</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <x-select x-model="form.contact_id" @change="onContactChange()" label="Proveedor beneficiary" required>
                            <option value="">Seleccionar proveedor</option>
                            @foreach($proveedores as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->document_number }})</option>
                            @endforeach
                        </x-select>
                        <x-select x-model="form.concept_type" @change="onConceptTypeChange()" label="Concepto de Pago" required>
                            <option value="">Seleccionar concepto</option>
                            @foreach($conceptTypes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div x-show="showInvoiceSelect" x-transition class="mt-4">
                        <x-select x-model="form.invoice_id" @change="onInvoiceChange()" label="Vincular a Factura Pendiente">
                            <option value="">Ninguna - Anticipo o Gasto Directo</option>
                            <template x-for="inv in invoices" :key="inv.id">
                                <option :value="inv.id" x-text="inv.series + '-' + inv.number + ' (S/ ' + inv.total_amount + ')'"></option>
                            </template>
                        </x-select>
                    </div>

                    <div x-show="form.invoice_id" x-transition class="mt-4 p-4 bg-white rounded-xl border border-primary-100 shadow-sm">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs font-bold text-primary-600 uppercase">Detalle de deuda vinculada</span>
                            <span class="text-[10px] text-surface-400 font-mono" x-text="'ID: #' + form.invoice_id"></span>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <p class="text-[10px] text-surface-400 uppercase font-bold">Total Factura</p>
                                <p class="text-lg font-black text-surface-900">S/ <span x-text="invoiceDetail.total"></span></p>
                            </div>
                            <div>
                                <p class="text-[10px] text-surface-400 uppercase font-bold">IGV</p>
                                <p class="text-sm font-bold text-surface-600">S/ <span x-text="invoiceDetail.igv"></span></p>
                            </div>
                            <div>
                                <p class="text-[10px] text-surface-400 uppercase font-bold">Fecha Emisión</p>
                                <p class="text-sm font-bold text-surface-600" x-text="invoiceDetail.fecha"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <x-select x-model="form.bank_account" label="Origen de Fondos (Banco/Caja)" required>
                        <option value="">Seleccionar cuenta bancaria</option>
                        @foreach($cuentas as $c)
                            <option value="{{ $c->id }}">{{ $c->bank_name }} - {{ $c->currency }} ({{ substr($c->account_number, -4) }})</option>
                        @endforeach
                    </x-select>
                    <x-select x-model="form.payment_method" label="Método de Liquidación" required>
                        <option value="transferencia">Transferencia Bancaria</option>
                        <option value="deposito">Depósito Directo</option>
                        <option value="efectivo">Efectivo en Caja</option>
                        <option value="cheque">Emisión de Cheque</option>
                    </x-select>
                    <x-input x-model="form.amount" type="number" step="0.01" label="Monto a Pagar (S/)" required class="text-lg font-bold text-red-600" />
                    <x-input x-model="form.reference" label="N° de Operación / Referencia" placeholder="Ej: OP-928374" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-surface-700 mb-1.5">Notas / Observaciones</label>
                    <textarea x-model="form.notes" rows="2" placeholder="Información adicional del pago..." class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-all"></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-surface-100">
                <x-btn variant="outline" size="sm" type="button" @click="$dispatch('close-modal-supplier-payment')">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" type="submit" x-bind:disabled="loading" x-bind:loading="loading">
                    <span x-text="isEditing ? 'Actualizar Registro' : 'Confirmar y Registrar Pago'"></span>
                </x-btn>
            </div>
        </form>
    </x-modal>
</div>

@push('scripts')
<script>
function supplierPaymentModule() {
    return {
        search: '{{ $search ?? '' }}',
        dateFrom: '{{ $dateFrom ?? '' }}',
        dateTo: '{{ $dateTo ?? '' }}',
        isEditing: false,
        loading: false,
        deleteId: null,
        form: {
            payment_number: 'PP-' + '{{ $nextNumber }}',
            payment_date: new Date().toISOString().split('T')[0],
            contact_id: '',
            concept_type: '',
            invoice_id: '',
            bank_account: '',
            payment_method: 'transferencia',
            currency: 'PEN',
            amount: '',
            reference: '',
            notes: ''
        },
        invoices: [],
        showInvoiceSelect: false,
        invoiceDetail: { total: '0.00', igv: '0.00', fecha: '-' },

        init() {
            // No action needed here for now
        },
        performSearch() {
            const url = new URL(window.location.href);
            if (this.search) url.searchParams.set('search', this.search);
            else url.searchParams.delete('search');
            if (this.dateFrom) url.searchParams.set('date_from', this.dateFrom);
            if (this.dateTo) url.searchParams.set('date_to', this.dateTo);
            window.location.href = url.toString();
        },
            if (detail && detail.payment) {
                const p = detail.payment;
                this.isEditing = true;
                this.formUrl = `{{ url('supplier-payments') }}/${p.id}`;
                this.form = {
                    id: p.id,
                    payment_number: p.number,
                    payment_date: p.payment_date.split('T')[0],
                    contact_id: p.contact_id,
                    concept_type: p.concept_type,
                    invoice_id: p.payable_id || '',
                    bank_account: p.source_id,
                    payment_method: p.payment_method,
                    currency: p.currency,
                    amount: p.amount,
                    reference: p.transaction_number || '',
                    notes: p.notes || ''
                };
                if(this.form.invoice_id) this.onInvoiceChange();
                this.updateShowFields();
            } else {
                this.resetForm();
            }
        },
        resetForm() {
            this.isEditing = false;
            this.form = {
                payment_number: 'PP-' + '{{ $nextNumber }}',
                payment_date: new Date().toISOString().split('T')[0],
                contact_id: '',
                concept_type: '',
                invoice_id: '',
                bank_account: '',
                payment_method: 'transferencia',
                currency: 'PEN',
                amount: '',
                reference: '',
                notes: ''
            };
            this.invoices = [];
            this.showInvoiceSelect = false;
        },
        onContactChange() {
            if (!this.form.contact_id) return;
            fetch(`/api/supplier-payments/invoices?contact_id=${this.form.contact_id}`)
                .then(r => r.json())
                .then(data => {
                    this.invoices = data;
                    this.updateShowFields();
                });
        },
        onConceptTypeChange() {
            this.updateShowFields();
        },
        updateShowFields() {
            this.showInvoiceSelect = this.form.concept_type === 'factura' && this.invoices.length > 0;
        },
        onInvoiceChange() {
            const inv = this.invoices.find(i => i.id == this.form.invoice_id);
            if (inv) {
                this.invoiceDetail = { total: inv.total_amount, igv: inv.igv, fecha: inv.issue_date };
                this.form.amount = inv.total_amount;
            } else {
                this.invoiceDetail = { total: '0.00', igv: '0.00', fecha: '-' };
                this.form.amount = '';
            }
        },
        confirmDelete(id) {
            this.deleteId = id;
            this.$dispatch('open-modal-delete-confirm');
        },
        async deletePayment() {
            if (!this.deleteId) return;
            try {
                const response = await fetch(`{{ url('supplier-payments') }}/${this.deleteId}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                if (response.ok) window.location.reload();
            } catch (e) { console.error(e); }
        },
        async submitForm() {
            if (this.loading) return;
            this.loading = true;
            
            const url = this.isEditing ? `{{ url('supplier-payments') }}/${this.form.id}` : '{{ route('purchases.supplier-payments.store') }}';
            const method = this.isEditing ? 'PUT' : 'POST';
            
            try {
                const response = await fetch(url, {
                    method: 'POST', // Use POST + _method for compatibility
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ ...this.form, _method: method })
                });
                if (response.ok) window.location.reload();
                else {
                    const data = await response.json();
                    alert(data.message || 'Error al guardar');
                }
            } catch (e) { console.error(e); }
            finally { this.loading = false; }
        }
    }
}
</script>
@endpush
@endsection

