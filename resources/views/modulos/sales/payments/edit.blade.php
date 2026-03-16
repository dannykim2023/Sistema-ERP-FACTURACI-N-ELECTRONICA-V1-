@extends('layouts.app')
@section('title', 'Editar Pago Recibido')

@section('page-header')
    <x-page-header title="Editar Pago Recibido" description="Modifica los detalles del cobro registrado">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('sales.received-payments.index') }}">
                Cancelar
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div x-data="{
        contactId: '{{ $payment->contact_id }}',
        amount: {{ $payment->amount }},
        paymentDate: '{{ $payment->payment_date->format('Y-m-d') }}',
        method: '{{ $payment->payment_method }}',
        transactionNumber: '{{ $payment->transaction_number }}',
        notes: '{{ $payment->notes }}',
        pendingInvoices: [],
        selectedInvoiceId: '{{ $payment->payable_id }}',
        loadingInvoices: false,

        init() {
            this.fetchInvoices();
        },

        async fetchInvoices() {
            if (!this.contactId) {
                this.pendingInvoices = [];
                return;
            }
            this.loadingInvoices = true;
            try {
                const response = await fetch(`/payments/pending/${this.contactId}`);
                if (response.ok) {
                    this.pendingInvoices = await response.json();
                }
            } finally {
                this.loadingInvoices = false;
            }
        },

        async submit() {
            if (!this.contactId || this.amount <= 0) {
                this.$dispatch('notify', { message: 'Por favor seleccione un cliente y un monto válido', type: 'error' });
                return;
            }

            const data = {
                contact_id: this.contactId,
                amount: this.amount,
                payment_date: this.paymentDate,
                payment_method: this.method,
                transaction_number: this.transactionNumber,
                notes: this.notes,
                payable_id: this.selectedInvoiceId,
                payable_type: this.selectedInvoiceId ? 'App\\Models\\Invoice' : null,
                _token: '{{ csrf_token() }}',
                _method: 'PUT'
            };

            const response = await fetch('{{ route('sales.received-payments.update', $payment) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            if (response.ok) {
                const res = await response.json();
                if (res.redirect) window.location.href = res.redirect;
            } else {
                this.$dispatch('notify', { message: 'Hubo un error al actualizar el pago', type: 'error' });
            }
        }
    }">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <div class="lg:col-span-3 space-y-6">
                {{-- Formulario Principal --}}
                <x-card>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-surface-700 mb-2">Cliente / Contacto</label>
                                <x-select name="contact_id" x-model="contactId" @change="fetchInvoices()" placeholder="Seleccione un cliente...">
                                    @foreach($contacts as $contact)
                                        <option value="{{ $contact->id }}">{{ $contact->name }} ({{ $contact->document_number }})</option>
                                    @endforeach
                                </x-select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-surface-700 mb-2">Monto Recibido</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-surface-400 font-bold">S/</span>
                                    <input type="number" x-model.number="amount" step="0.01" class="w-full pl-10 pr-4 py-3 rounded-xl border border-surface-300 focus:ring-primary-500/30 focus:border-primary-400 font-black text-2xl text-primary-700 bg-primary-50/30">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-surface-700 mb-2">Fecha de Recepción</label>
                                <x-input type="date" x-model="paymentDate" class="py-3" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-surface-700 mb-2">Método de Pago</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <template x-for="m in [
                                    {id: 'transferencia', label: 'Transferencia'}, 
                                    {id: 'efectivo', label: 'Efectivo'}, 
                                    {id: 'yape_plin', label: 'Yape/Plin'}, 
                                    {id: 'tarjeta', label: 'Tarjeta'}
                                ]">
                                    <button type="button" 
                                        @click="method = m.id"
                                        :class="method === m.id ? 'bg-primary-600 border-primary-600 text-white shadow-lg shadow-primary-500/30 scale-[1.02]' : 'bg-white border-surface-200 text-surface-600 hover:bg-surface-50'"
                                        class="px-4 py-3 rounded-xl border text-sm font-bold transition-all flex items-center justify-center gap-2"
                                    >
                                        <span x-text="m.label"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-surface-700 mb-2">N° de Operación / Referencia</label>
                                <x-input type="text" x-model="transactionNumber" placeholder="Ej: 154879623" class="py-3" />
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-surface-700 mb-2">Notas / Observaciones</label>
                                <textarea x-model="notes" rows="1" class="w-full px-4 py-3 rounded-xl border border-surface-300 focus:ring-primary-500/30 focus:border-primary-400 text-sm" placeholder="Opcional..."></textarea>
                            </div>
                        </div>
                    </div>
                </x-card>
            </div>

            <div class="space-y-6">
                {{-- Asociación con Factura --}}
                <x-card>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center gap-2 mb-2">
                             <div class="w-8 h-8 rounded-lg bg-warning-100 flex items-center justify-center text-warning-600">
                                <x-icon name="document-text" class="w-5 h-5" />
                             </div>
                             <h3 class="font-bold text-surface-800 text-sm uppercase tracking-wider">Vincular Factura</h3>
                        </div>
                        
                        <p class="text-xs text-surface-500 leading-relaxed">Si el pago corresponde a una deuda, selecciona el comprobante aquí.</p>
                        
                        <div x-show="loadingInvoices" class="flex justify-center py-8">
                            <span class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600"></span>
                        </div>

                        <div x-show="!loadingInvoices && pendingInvoices.length > 0" class="space-y-3 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                            <template x-for="invoice in pendingInvoices" :key="invoice.id">
                                <label class="flex items-center p-4 rounded-xl border border-surface-100 hover:bg-primary-50 hover:border-primary-200 transition-all cursor-pointer group relative overflow-hidden">
                                    <div x-show="selectedInvoiceId == invoice.id" class="absolute left-0 top-0 bottom-0 w-1 bg-primary-500"></div>
                                    <input type="radio" name="payable_id" :value="invoice.id" x-model="selectedInvoiceId" class="text-primary-600 focus:ring-primary-500 w-5 h-5">
                                    <div class="ml-4 flex-1">
                                        <div class="text-sm font-black text-surface-900" x-text="invoice.series + '-' + invoice.number"></div>
                                        <div class="text-[11px] font-bold text-primary-600 mt-0.5" x-text="'Saldo: S/ ' + parseFloat(invoice.total_amount).toFixed(2)"></div>
                                    </div>
                                    <x-badge variant="warning" size="xs" class="font-bold">Pendiente</x-badge>
                                </label>
                            </template>
                        </div>

                        {{-- Nota: En edición, si el pago ya tiene una factura, esta debería aparecer marcada --}}
                        <div x-show="!loadingInvoices && pendingInvoices.length === 0 && contactId" class="text-center py-8">
                            <div class="text-surface-300 mb-2">
                                <x-icon name="check-circle" class="w-12 h-12 mx-auto" />
                            </div>
                            <p class="text-surface-500 text-sm font-medium">Sin facturas pendientes</p>
                        </div>
                    </div>
                </x-card>

                <div class="p-1 rounded-2xl bg-surface-100/50">
                    <x-btn @click="submit" class="w-full py-4 rounded-xl shadow-xl shadow-primary-500/20" size="lg" icon="check">
                        Actualizar Cobro
                    </x-btn>
                </div>
            </div>
        </div>
    </div>
@endsection
