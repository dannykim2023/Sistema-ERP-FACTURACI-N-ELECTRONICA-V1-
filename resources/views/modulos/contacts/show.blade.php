@extends('layouts.app')

@section('title', 'Detalle de ' . ($contact->type === 'cliente' ? 'Cliente' : 'Proveedor'))

@section('page-header')
    <x-page-header :title="$contact->name" :description="'Perfil detallado del ' . ($contact->type === 'cliente' ? 'cliente' : 'proveedor')">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="pencil" @click="$dispatch('open-modal-edit-contact')">Editar</x-btn>
            <div class="h-8 w-px bg-surface-200 mx-2"></div>
            @if($contact->type === 'cliente')
                <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.invoices.create', ['contact_id' => $contact->id]) }}">Nueva Factura</x-btn>
            @else
                <x-btn variant="primary" size="sm" icon="plus" href="{{ route('purchases.purchase-invoices.create', ['contact_id' => $contact->id]) }}">Nueva Compra</x-btn>
            @endif
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<div x-data="contactShow()" class="space-y-6">
    
    {{-- Floating Action Button for Payments (Mobile/Quick) --}}
    <div class="fixed bottom-8 right-8 z-50 lg:hidden">
        <button @click="$dispatch('open-modal-payment')" class="w-14 h-14 bg-primary-600 rounded-full shadow-2xl flex items-center justify-center text-white hover:bg-primary-700 transition-all active:scale-95">
            <x-icon name="banknotes" class="w-6 h-6" />
        </button>
    </div>

    {{-- Main Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        {{-- ... kept for brevity in thought, but I will replace the whole section to ensure x-data is correct ... --}}
        <x-card class="bg-gradient-to-br from-primary-500 to-primary-700 text-white border-none shadow-lg overflow-hidden relative group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <div class="relative z-10 p-5">
                <p class="text-primary-100 text-xs font-bold uppercase tracking-wider mb-1">Deuda Pendiente</p>
                <h3 class="text-3xl font-black">S/ {{ number_format($totalDebt, 2) }}</h3>
                <div class="mt-4 flex items-center text-xs bg-white/20 w-fit px-2 py-1 rounded-full backdrop-blur-md">
                    <x-icon name="exclamation-triangle" class="w-3 h-3 mr-1" />
                    <span>Requiere seguimiento</span>
                </div>
            </div>
        </x-card>

        <x-card class="p-5 border-surface-200 hover:border-success-300 transition-colors group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-success-50 text-success-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <x-icon name="banknotes" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-surface-500 text-xs font-bold uppercase">Total Cobrado</p>
                    <p class="text-2xl font-bold text-surface-900">S/ {{ number_format($totalPaid, 2) }}</p>
                </div>
            </div>
        </x-card>

        <x-card class="p-5 border-surface-200 hover:border-info-300 transition-colors group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-info-50 text-info-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <x-icon name="document-text" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-surface-500 text-xs font-bold uppercase">Comprobantes</p>
                    <p class="text-2xl font-bold text-surface-900">{{ $contact->type === 'cliente' ? $contact->invoices->count() : $contact->purchaseInvoices->count() }}</p>
                </div>
            </div>
        </x-card>

        <x-card class="p-5 border-surface-200 hover:border-primary-300 transition-colors group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <x-icon name="calculator" class="w-6 h-6" />
                </div>
                <div>
                    <p class="text-surface-500 text-xs font-bold uppercase">Saldo a Favor</p>
                    <p class="text-2xl font-bold text-surface-900">S/ 0.00</p>
                </div>
            </div>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Basic Info --}}
        <div class="space-y-6">
            <x-card title="Información General" icon="information-circle">
                <div class="p-5 space-y-4">
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-surface-400 uppercase">Documento</span>
                        <div class="flex items-center gap-2 mt-1">
                            <x-badge :text="$contact->document_type" color="info" />
                            <span class="font-mono text-surface-700">{{ $contact->document_number }}</span>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-surface-400 uppercase">Contacto</span>
                        <div class="space-y-1 mt-1">
                            <div class="flex items-center text-sm text-surface-600">
                                <x-icon name="phone" class="w-4 h-4 mr-2 text-surface-400" />
                                {{ $contact->phone ?: 'No registrado' }}
                            </div>
                            <div class="flex items-center text-sm text-surface-600">
                                <x-icon name="email" class="w-4 h-4 mr-2 text-surface-400" />
                                {{ $contact->email ?: 'No registrado' }}
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-surface-400 uppercase">Dirección</span>
                        <div class="flex items-start text-sm text-surface-600 mt-1">
                            <x-icon name="map-pin" class="w-4 h-4 mr-2 text-surface-400 mt-0.5" />
                            <span>{{ $contact->address ?: 'No registrada' }}</span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-surface-100 italic text-xs text-surface-400">
                        Registrado el {{ $contact->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            </x-card>

            <x-card title="Atajos Públicos" class="bg-surface-50/50">
                <div class="p-4 grid grid-cols-1 gap-2">
                    <x-btn variant="outline" size="sm" class="justify-start w-full" icon="receipt" href="#">Historial de Ventas</x-btn>
                    <x-btn variant="outline" size="sm" class="justify-start w-full" icon="document-duplicate" href="#">Estados de Cuenta</x-btn>
                    <x-btn variant="outline" size="sm" class="justify-start w-full" icon="megaphone" href="#">Enviar Recordatorio</x-btn>
                </div>
            </x-card>
        </div>

        {{-- Right: Main Content (Tabs) --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-surface-200 overflow-hidden">
                {{-- Tab Header --}}
                <div class="flex border-b border-surface-100 bg-surface-50/50">
                    <button @click="activeTab = 'resumen'" :class="activeTab === 'resumen' ? 'border-primary-500 text-primary-600 bg-white' : 'border-transparent text-surface-500 hover:bg-surface-100'" class="px-6 py-4 text-sm font-bold border-b-2 transition-all cursor-pointer">
                        Últimos Items
                    </button>
                    <button @click="activeTab = 'documentos'" :class="activeTab === 'documentos' ? 'border-primary-500 text-primary-600 bg-white' : 'border-transparent text-surface-500 hover:bg-surface-100'" class="px-6 py-4 text-sm font-bold border-b-2 transition-all cursor-pointer">
                        Comprobantes ({{ $contact->type === 'cliente' ? $contact->invoices->count() : $contact->purchaseInvoices->count() }})
                    </button>
                    <button @click="activeTab = 'pagos'" :class="activeTab === 'pagos' ? 'border-primary-500 text-primary-600 bg-white' : 'border-transparent text-surface-500 hover:bg-surface-100'" class="px-6 py-4 text-sm font-bold border-b-2 transition-all cursor-pointer">
                        Pagos Registrados
                    </button>
                </div>

                <div class="min-h-[400px]">
                    {{-- Resumen de Items --}}
                    <div x-show="activeTab === 'resumen'" class="divide-y divide-surface-100">
                        @php
                            $docs = $contact->type === 'cliente' ? $contact->invoices : $contact->purchaseInvoices;
                            $items = $docs->flatMap->items->take(10);
                        @endphp
                        @forelse($items as $item)
                            <div class="p-4 flex items-center justify-between hover:bg-surface-50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-surface-100 flex items-center justify-center">
                                        <x-icon name="cube" class="w-5 h-5 text-surface-400" />
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-surface-800">{{ $item->name ?? $item->description }}</p>
                                        <p class="text-xs text-surface-500">Cant: {{ number_format($item->quantity, 2) }} • Precio: S/ {{ number_format($item->unit_price, 2) }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-surface-900">S/ {{ number_format($item->subtotal ?? ($item->quantity * $item->unit_price), 2) }}</p>
                                    <p class="text-[10px] text-surface-400 uppercase tracking-tighter">{{ ($inv->issue_date)->format('d M, Y') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="p-12 text-center">
                                <div class="w-16 h-16 bg-surface-100 rounded-full flex items-center justify-center mx-auto mb-4 text-surface-300">
                                    <x-icon name="shopping-cart" class="w-8 h-8" />
                                </div>
                                <p class="text-surface-500">No hay items vendidos a este cliente.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Documentos --}}
                    <div x-show="activeTab === 'documentos'">
                        <x-table :headers="[
                            ['label' => 'Fecha'],
                            ['label' => 'Número'],
                            ['label' => 'Total', 'class' => 'text-right'],
                            ['label' => 'Pendiente', 'class' => 'text-right'],
                            ['label' => 'Estado'],
                            ['label' => 'Acciones'],
                        ]">
                            @forelse(($contact->type === 'cliente' ? $contact->invoices : $contact->purchaseInvoices)->sortByDesc('issue_date') as $inv)
                                @php
                                    $paid = $inv->payments->sum('amount');
                                    $due = ($inv->total_amount ?? 0) - $paid;
                                @endphp
                                <tr class="hover:bg-surface-50 transition-colors group">
                                    <td class="px-4 py-3 text-sm text-surface-600">{{ $inv->issue_date->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm font-bold text-surface-800">{{ ($inv->series ?? $inv->serie ?? 'N/A') }}-{{ $inv->number }}</td>
                                    <td class="px-4 py-3 text-sm text-right font-medium text-surface-500">S/ {{ number_format($inv->total_amount, 2) }}</td>
                                    <td class="px-4 py-3 text-sm text-right font-bold {{ $due > 0 ? 'text-red-600' : 'text-success-600' }}">S/ {{ number_format($due, 2) }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <x-badge 
                                            :text="$due <= 0 ? 'Pagado' : ($paid > 0 ? 'Parcial' : 'Pendiente')" 
                                            :color="$due <= 0 ? 'success' : ($paid > 0 ? 'warning' : 'danger')" 
                                        />
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @if($due > 0)
                                                <x-btn variant="success" size="xs" icon="banknotes" @click="openPaymentModal({{ json_encode($inv) }}, {{ $due }})">Pagar</x-btn>
                                            @endif
                                            @php
                                                $showRoute = $contact->type === 'cliente' 
                                                    ? route('sales.invoices.show', $inv) 
                                                    : route('purchases.purchase-invoices.show', $inv);
                                            @endphp
                                            <x-btn variant="ghost" size="xs" icon="eye" href="{{ $showRoute }}"></x-btn>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-12 text-center text-surface-400">Sin comprobantes registrados.</td>
                                </tr>
                            @endforelse
                        </x-table>
                    </div>

                    {{-- Historial de Pagos --}}
                    <div x-show="activeTab === 'pagos'">
                        <x-table :headers="[
                            ['label' => 'Fecha de Pago'],
                            ['label' => 'Comprobante'],
                            ['label' => 'Método'],
                            ['label' => 'Monto', 'class' => 'text-right'],
                        ]">
                            @php
                                $docs = $contact->type === 'cliente' ? $contact->invoices : $contact->purchaseInvoices;
                                $payments = $docs->flatMap->payments->sortByDesc('payment_date');
                            @endphp
                            @forelse($payments as $p)
                                <tr class="hover:bg-surface-50 transition-colors">
                                    <td class="px-4 py-3 text-sm text-surface-600">{{ \Carbon\Carbon::parse($p->payment_date)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-surface-800">
                                        {{ $p->payable->series ?? $p->payable->serie ?? 'N/A' }}-{{ $p->payable->number }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-surface-500 italic">{{ $p->payment_method }}</td>
                                    <td class="px-4 py-3 text-sm text-right font-bold text-success-600">S/ {{ number_format($p->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-12 text-center text-surface-400">No se han registrado pagos aún.</td>
                                </tr>
                            @endforelse
                        </x-table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL: REGISTRAR PAGO --}}
    <x-modal id="payment" title="Registrar Pago" size="md">
        <form @submit.prevent="submitPayment()" class="p-4 space-y-4">
            <div class="bg-primary-50 p-3 rounded-lg border border-primary-100 flex items-center justify-between mb-4">
                <div>
                    <p class="text-[10px] font-bold text-primary-600 uppercase tracking-widest">Documento</p>
                    <p class="text-sm font-black text-primary-900" x-text="paymentForm.invoiceNum"></p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-bold text-primary-600 uppercase tracking-widest">Saldo Pendiente</p>
                    <p class="text-sm font-black text-primary-900" x-text="'S/ ' + paymentForm.maxAmount.toFixed(2)"></p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-xs font-bold text-surface-500 uppercase mb-1">Monto a Pagar</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-surface-400 text-sm">S/</span>
                        <input type="number" step="0.01" x-model="paymentForm.amount" 
                            class="w-full pl-8 pr-4 py-2.5 rounded-lg border border-surface-200 focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none text-sm font-bold">
                    </div>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-xs font-bold text-surface-500 uppercase mb-1">Fecha de Pago</label>
                    <input type="date" x-model="paymentForm.date" 
                        class="w-full px-4 py-2.5 rounded-lg border border-surface-200 focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none text-sm font-medium">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-surface-500 uppercase mb-1">Método de Pago</label>
                <select x-model="paymentForm.method" 
                    class="w-full px-4 py-2.5 rounded-lg border border-surface-200 focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none text-sm cursor-pointer bg-white">
                    <option value="Efectivo">Efectivo</option>
                    <option value="Transferencia">Transferencia</option>
                    <option value="Tarjeta">Tarjeta</option>
                    <option value="Yape/Plin">Yape/Plin</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-surface-500 uppercase mb-1">Caja o Banco Destino</label>
                <select x-model="paymentForm.source" 
                    class="w-full px-4 py-2.5 rounded-lg border border-surface-200 focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none text-sm cursor-pointer bg-white">
                    <optgroup label="Cajas">
                        @foreach($cashBoxes as $box)
                            <option value="App\Models\CashBox-{{ $box->id }}">{{ $box->name }}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Bancos">
                        @foreach($bankAccounts as $bank)
                            <option value="App\Models\BankAccount-{{ $bank->id }}">{{ $bank->bank_name }} - {{ $bank->account_number }}</option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            <div class="pt-4 flex gap-3">
                <x-btn variant="outline" size="sm" class="flex-1" @click="$dispatch('close-modal-payment')">Cancelar</x-btn>
                <x-btn variant="success" size="sm" class="flex-1" type="submit" ::disabled="submitting">
                    <template x-if="!submitting"><span>Confirmar Pago</span></template>
                    <template x-if="submitting"><x-icon name="arrow-path" class="w-4 h-4 animate-spin" /></template>
                </x-btn>
            </div>
        </form>
    </x-modal>
</div>

@push('scripts')
<script>
function contactShow() {
    return {
        activeTab: 'resumen',
        submitting: false,
        paymentForm: {
            invoiceId: null,
            invoiceNum: '',
            maxAmount: 0,
            amount: 0,
            date: new Date().toISOString().split('T')[0],
            method: 'Efectivo',
            source: '{{ $cashBoxes->first() ? "App\Models\CashBox-".$cashBoxes->first()->id : "" }}'
        },
        openPaymentModal(invoice, due) {
            this.paymentForm.invoiceId = invoice.id;
            this.paymentForm.invoiceNum = (invoice.series || 'N/A') + '-' + invoice.number;
            this.paymentForm.maxAmount = due;
            this.paymentForm.amount = due;
            this.$dispatch('open-modal-payment');
        },
        async submitPayment() {
            if (this.paymentForm.amount <= 0 || this.paymentForm.amount > this.paymentForm.maxAmount) {
                alert('Monto inválido');
                return;
            }
            
            this.submitting = true;
            const sourceParts = this.paymentForm.source.split('-');
            const isClient = '{{ $contact->type }}' === 'cliente';
            
            // Determinar URL y Payload según tipo de contacto
            let url = isClient 
                ? '{{ route('sales.received-payments.store', [], false) }}' 
                : '{{ route('purchases.supplier-payments.store', [], false) }}';
            
            let payload = isClient ? {
                contact_id: '{{ $contact->id }}',
                amount: this.paymentForm.amount,
                payment_date: this.paymentForm.date,
                payment_method: this.paymentForm.method,
                payable_id: this.paymentForm.invoiceId,
                payable_type: 'App\\Models\\Invoice',
                source_id: sourceParts[1],
                source_type: sourceParts[0],
                transaction_number: ''
            } : {
                contact_id: '{{ $contact->id }}',
                amount: this.paymentForm.amount,
                payment_date: this.paymentForm.date,
                payment_method: this.paymentForm.method,
                concept_type: 'factura',
                invoice_id: this.paymentForm.invoiceId,
                bank_account: sourceParts[1], // El controlador de compras busca este campo
                reference: ''
            };
            
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                if (response.ok) {
                    this.$dispatch('close-modal-payment');
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: { message: 'Pago registrado con éxito', type: 'success' }
                    }));
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    const error = await response.json();
                    alert(error.message || 'Error al procesar el pago');
                }
            } catch (e) {
                console.error(e);
                alert('Error técnico: ' + e.message);
            } finally {
                this.submitting = false;
            }
        }
    }
}
</script>
@endpush
@endsection

