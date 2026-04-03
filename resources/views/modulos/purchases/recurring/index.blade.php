@extends('layouts.app')

@section('title', 'Pagos Recurrentes')

@section('page-header')
    <x-page-header title="Suscripciones y Recurrencias" description="Gestiona los pagos automáticos que realizas mensualmente a tus proveedores">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-recurring-payment')">Nuevo Pago Recurrente</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<div x-data="recurringPaymentModule()" 
     x-init="init()"
     x-on:open-modal-recurring-payment.window="initForm($event.detail)"
     x-on:confirm-delete.window="deleteRecurring()">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <x-widget title="Pagos Activos" :value="$counts['active'] ?? 0" icon="arrow-path" color="success" />
        <x-widget title="Suscripciones Pausadas" :value="$counts['paused'] ?? 0" icon="pause-circle" color="warning" />
        <x-widget title="Egreso Mensual Proyectado" :value="'S/ ' . number_format($counts['monthly_total'] ?? 0, 2)" icon="presentation-chart-line" color="primary" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="relative flex-1 max-w-sm">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" x-model="search" @keyup.enter="performSearch()" placeholder="Buscar por nombre o proveedor..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
            <select x-model="statusFilter" @change="performSearch()" class="rounded-xl border border-surface-200 px-3 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-primary-500/20">
                <option value="">Todos los estados</option>
                <option value="active">Activos</option>
                <option value="paused">Pausados</option>
                <option value="finished">Finalizados</option>
            </select>
        </div>

        <x-table :headers="[
            ['label' => 'Nombre / Descripción'],
            ['label' => 'Proveedor'],
            ['label' => 'Frecuencia'],
            ['label' => 'Monto'],
            ['label' => 'Próxima Fecha'],
            ['label' => 'Estado'],
            ['label' => 'Acciones', 'class' => 'w-32 text-right']
        ]" :paginator="$recurringPayments">
            @forelse($recurringPayments as $item)
                <tr class="hover:bg-surface-50/50 group transition-colors">
                    <td class="px-4 py-4 font-bold text-surface-900">
                        {{ $item->name }}
                        @if($item->description)
                            <p class="text-[10px] text-surface-400 italic font-normal line-clamp-1 truncate max-w-xs">{{ $item->description }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm text-surface-600">{{ $item->contact?->name ?? 'Gasto General' }}</td>
                    <td class="px-4 py-4"><x-badge :text="strtoupper($item->frequency)" color="indigo" variant="outline" size="sm" /></td>
                    <td class="px-4 py-4 font-black text-surface-900">
                        {{ $item->currency === 'USD' ? '$ ' : 'S/ ' }}{{ number_format($item->amount, 2) }}
                    </td>
                    <td class="px-4 py-4 text-sm text-surface-500 font-bold">{{ $item->next_payment_date?->format('d/m/Y') ?? 'Fin de ciclo' }}</td>
                    <td class="px-4 py-4">
                        @if($item->status === 'active')
                            <x-badge text="Ejecutando" color="success" size="sm" />
                        @elseif($item->status === 'paused')
                            <x-badge text="Pausado" color="warning" size="sm" />
                        @else
                            <x-badge text="Finalizado" color="danger" size="sm" />
                        @endif
                    </td>
                    <td class="px-4 py-4 text-right">
                        <div class="flex items-center justify-end gap-1 transition-opacity">
                            <button @click="executeNow({{ $item->id }})" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-green-600 transition-colors" title="Ejecutar Pago Ahora">
                                <x-icon name="play" class="w-4 h-4" />
                            </button>
                            <button @click="editRecurring({{ json_encode($item) }})" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors" title="Editar">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </button>
                            <button @click="confirmDelete({{ $item->id }})" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors" title="Eliminar">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center text-surface-400 italic">No se encontraron pagos recurrentes activos.</td>
                </tr>
            @endforelse
        </x-table>
    </x-card>

    {{-- MODAL RECURRENCIA --}}
    <x-modal id="recurring-payment" title="Gestión de Recurrencia" size="lg">
        <form @submit.prevent="submitForm">
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <x-input x-model="form.name" label="Nombre de la Suscripción" placeholder="Ej: Pago de Internet, Alquiler de Local" required />
                    <x-select x-model="form.supplier_id" label="Proveedor Beneficiario">
                        <option value="">Sin proveedor (Gasto Directo)</option>
                        @foreach($proveedores as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->document_number }})</option>
                        @endforeach
                    </x-select>
                </div>

                <div class="p-5 bg-surface-50 rounded-2xl border border-surface-200">
                    <h4 class="text-xs font-bold text-surface-500 uppercase tracking-widest mb-4">Configuración de Frecuencia</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <x-select x-model="form.frequency" label="Periodicidad">
                            <option value="diario">Diario</option>
                            <option value="semanal">Semanal</option>
                            <option value="quincenal">Quincenal</option>
                            <option value="mensual">Mensual (Recomendado)</option>
                            <option value="anual">Anual</option>
                        </x-select>
                        <x-input x-model="form.start_date" type="date" label="Fecha de Inicio" required />
                        <x-input x-model="form.end_date" type="date" label="Fecha de Término" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <x-input x-model="form.amount" type="number" step="0.01" label="Monto Recurrente (S/)" required class="text-lg font-bold text-primary-600" />
                    <x-select x-model="form.currency" label="Moneda de Emisión">
                        <option value="PEN">Soles (PEN)</option>
                        <option value="USD">Dólares (USD)</option>
                    </x-select>
                    <x-select x-model="form.payment_account_id" label="Cuenta de Pago de Referencia">
                        <option value="">Seleccionar cuenta por defecto</option>
                        @foreach($cuentas as $c)
                            <option value="{{ $c['id'] }}">{{ $c['nombre'] }} - {{ $c['moneda'] }}</option>
                        @endforeach
                    </x-select>
                    <x-select x-model="form.payment_method" label="Método de Pago Sugerido">
                        <option value="transferencia">Transferencia</option>
                        <option value="efectivo">Efectivo</option>
                        <option value="deposito">Depósito</option>
                    </x-select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-surface-700 mb-1.5">Descripción o Motivo</label>
                    <textarea x-model="form.description" rows="2" placeholder="Detalles de la recurrencia..." class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-all"></textarea>
                </div>

                <div class="flex items-center gap-3 p-4 bg-primary-50/50 rounded-2xl border border-primary-100">
                    <input type="checkbox" x-model="form.auto_approve" id="auto_approve_chk" class="w-5 h-5 rounded border-primary-300 text-primary-500 focus:ring-primary-500/20">
                    <label for="auto_approve_chk" class="text-sm font-bold text-primary-700">Aprobar y Registrar Egreso automáticamente en cada ciclo</label>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-surface-100">
                <x-btn variant="outline" size="sm" type="button" @click="$dispatch('close-modal-recurring-payment')">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" type="submit" x-bind:disabled="loading" x-bind:loading="loading">
                    <span x-text="isEditing ? 'Actualizar Recurrencia' : 'Crear Ciclo Recurrente'"></span>
                </x-btn>
            </div>
        </form>
    </x-modal>
</div>

@push('scripts')
<script>
function recurringPaymentModule() {
    return {
        search: '{{ $search ?? '' }}',
        statusFilter: '{{ $status ?? '' }}',
        isEditing: false,
        loading: false,
        deleteId: null,
        form: {
            name: '',
            supplier_id: '',
            frequency: 'mensual',
            start_date: new Date().toISOString().split('T')[0],
            end_date: '',
            amount: '',
            currency: 'PEN',
            payment_account_id: '',
            payment_method: 'transferencia',
            description: '',
            auto_approve: false
        },

        init() {
            // No action needed
        },
        performSearch() {
            const url = new URL(window.location.href);
            if (this.search) url.searchParams.set('search', this.search);
            else url.searchParams.delete('search');
            if (this.statusFilter) url.searchParams.set('status', this.statusFilter);
            else url.searchParams.delete('status');
            window.location.href = url.toString();
        },
        initForm(detail) {
            if (detail && detail.recurring) {
                this.editRecurring(detail.recurring);
                return;
            }
            this.resetForm();
            this.$dispatch('open-modal-recurring-payment');
        },
        editRecurring(item) {
            this.isEditing = true;
            this.form = {
                id: item.id,
                name: item.name,
                supplier_id: item.contact_id || '',
                frequency: item.frequency,
                start_date: item.start_date ? item.start_date.split('T')[0] : '',
                end_date: item.end_date ? item.end_date.split('T')[0] : '',
                amount: item.amount,
                currency: item.currency,
                payment_account_id: item.payment_account_id || '',
                payment_method: item.payment_method || 'transferencia',
                description: item.description || '',
                auto_approve: item.auto_approve == 1
            };
            this.$dispatch('open-modal-recurring-payment');
        },
        resetForm() {
            this.isEditing = false;
            this.form = {
                name: '', supplier_id: '', frequency: 'mensual',
                start_date: new Date().toISOString().split('T')[0],
                end_date: '', amount: '', currency: 'PEN',
                payment_account_id: '', payment_method: 'transferencia',
                description: '', auto_approve: false
            };
        },
        confirmDelete(id) {
            this.deleteId = id;
            this.$dispatch('open-modal-delete-confirm');
        },
        async deleteRecurring() {
            if (!this.deleteId) return;
            try {
                const response = await fetch(`{{ url('purchase-recurring') }}/${this.deleteId}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ _method: 'DELETE' })
                });
                if (response.ok) window.location.reload();
            } catch (e) { console.error(e); }
        },
        async executeNow(id) {
            if (!confirm('¿Ejecutar este ciclo de pago inmediatamente?')) return;
            try {
                const r = await fetch(`{{ url('purchase-recurring') }}/${id}/execute`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                if (r.ok) window.location.reload();
                else alert('No se pudo ejecutar el pago.');
            } catch (e) { console.error(e); }
        },
        async submitForm() {
            if (this.loading) return;
            this.loading = true;
            
            const url = this.isEditing ? `{{ url('purchase-recurring') }}/${this.form.id}` : '{{ route('purchases.recurring.store') }}';
            const method = this.isEditing ? 'PUT' : 'POST';
            
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ ...this.form, _method: method })
                });
                if (response.ok) window.location.reload();
                else {
                    const data = await response.json();
                    alert(data.message || 'Error al procesar la solicitud');
                }
            } catch (e) { console.error(e); }
            finally { this.loading = false; }
        }
    }
}
</script>
@endpush
@endsection

