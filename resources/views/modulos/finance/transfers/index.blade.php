@extends('layouts.app')
@section('title', 'Transferencias')
@section('page-header')
    <x-page-header title="Transferencias" description="Transferencias entre cuentas">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-transfer')">Nueva Transferencia</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$search = $search ?? '';
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
$accounts = $accounts ?? \App\Models\BankAccount::all();
$cashBoxes = $cashBoxes ?? \App\Models\CashBox::all();
$editTransfer = $editTransfer ?? null;
@endphp

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-widget title="Total Transferencias" :value="$counts['total']" icon="arrows-right-left" color="primary" />
        <x-widget title="Monto Total" :value="'S/ ' . number_format($counts['total_amount'], 2)" icon="banknotes" color="success" />
        <x-widget title="Hoy" :value="collect($transfers->items())->where('transfer_date', today())->count()" icon="calendar" color="info" />
    </div>

    <x-card :padding="false" class="border border-surface-100 shadow-sm overflow-hidden !rounded-xl">
        <div class="p-4 border-b border-surface-100 bg-surface-50/50">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-icon name="magnifying-glass" class="w-4 h-4 text-surface-400" />
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por referencia..." class="w-full pl-10 pr-4 py-2 bg-white border border-surface-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none transition-all">
                </div>
                <div class="flex items-center gap-2">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-lg border border-surface-200 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none">
                    <span class="text-surface-400">al</span>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-lg border border-surface-200 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none">
                </div>
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Filtrar</x-btn>
                @if($search || $dateFrom || $dateTo)
                    <x-btn variant="outline" size="sm" route="finance.transfers.index" icon="x-mark">Limpiar</x-btn>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-surface-50 border-b border-surface-100 text-surface-500 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-6 py-4 text-center w-12">#</th>
                        <th class="px-6 py-4">Fecha</th>
                        <th class="px-6 py-4">Origen / Destino</th>
                        <th class="px-6 py-4">Referencia</th>
                        <th class="px-6 py-4 text-right">Monto</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100">
                    @forelse($transfers as $transfer)
                        <tr class="hover:bg-surface-50/50 transition-colors group">
                            <td class="px-6 py-4 text-center">
                                <div class="w-8 h-8 rounded-lg bg-surface-100 flex items-center justify-center text-surface-500 group-hover:bg-primary-50 group-hover:text-primary-600 transition-colors">
                                    <x-icon name="arrow-right-left" class="w-4 h-4" />
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-surface-800">{{ $transfer->transfer_date->format('d M, Y') }}</div>
                                <div class="text-[10px] text-surface-400">{{ $transfer->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="text-sm">
                                        <span class="font-medium text-surface-700 truncate inline-block max-w-[150px]">
                                            @if($transfer->fromAccount)
                                                {{ $transfer->fromAccount->bank_name ?? $transfer->fromAccount->name ?? 'Caja' }}
                                            @else
                                                -
                                            @endif
                                        </span>
                                        <x-icon name="arrow-long-right" class="w-3 h-3 text-surface-300 mx-1 inline" />
                                        <span class="font-medium text-surface-700 truncate inline-block max-w-[150px]">
                                            @if($transfer->toAccount)
                                                {{ $transfer->toAccount->bank_name ?? $transfer->toAccount->name ?? 'Caja' }}
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1 mt-1 text-[10px]">
                                    <span class="px-1.5 py-0.5 rounded bg-surface-100 text-surface-500 font-bold uppercase tracking-tighter">
                                        {{ $transfer->from_account_type == 'bank' ? 'Banco' : 'Caja' }}
                                    </span>
                                    <x-icon name="chevron-right" class="w-2 h-2 text-surface-200" />
                                    <span class="px-1.5 py-0.5 rounded bg-surface-100 text-surface-500 font-bold uppercase tracking-tighter">
                                        {{ $transfer->to_account_type == 'bank' ? 'Banco' : 'Caja' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-surface-600 truncate max-w-[120px]">{{ $transfer->reference ?? 'Sin ref.' }}</div>
                                @if($transfer->is_reconciled)
                                    <x-badge text="Conciliado" color="success" size="xs" class="mt-1" />
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="text-sm font-black text-primary-600">
                                    {{ $transfer->currency === 'PEN' ? 'S/ ' : '$ ' }}{{ number_format($transfer->amount, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1 transition-opacity">
                                    <x-btn variant="outline" size="xs" @click="$dispatch('open-modal-transfer', {{ $transfer->toJson() }})" icon="pencil" title="Editar" />
                                    <form action="{{ route('finance.transfers.destroy', $transfer) }}" method="POST" onsubmit="return confirm('¿Eliminar esta transferencia?')">
                                        @csrf @method('DELETE')
                                        <x-btn variant="outline" size="xs" type="submit" icon="trash" class="text-red-500 hover:bg-red-50 hover:border-red-100" title="Eliminar" />
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-12 h-12 rounded-full bg-surface-50 flex items-center justify-center">
                                        <x-icon name="arrow-right-left" class="w-6 h-6 text-surface-300" />
                                    </div>
                                    <div class="text-sm text-surface-400">No se encontraron transferencias.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transfers->hasPages())
            <div class="px-6 py-4 border-t border-surface-100">
                {{ $transfers->links() }}
            </div>
        @endif
    </x-card>

    <x-modal id="transfer" title="Nueva Transferencia" size="md">
        <div x-data="transferForm()">
            <form :action="formUrl" method="POST">
                @csrf
                <template x-if="editMode">
                    @method('PUT')
                </template>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Cuenta Origen</label>
                            <select x-model="form.from_account_type" name="from_account_type" id="from_type" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                                <option value="bank">Cuenta Bancaria</option>
                                <option value="cash">Caja</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Seleccionar</label>
                            <select x-model="form.from_account_id" name="from_account_id" id="from_account" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                                <template x-if="form.from_account_type == 'bank'">
                                    @foreach($accounts as $acc)
                                        <option value="{{ $acc->id }}">{{ $acc->bank_name }} - {{ $acc->account_number }}</option>
                                    @endforeach
                                </template>
                                <template x-if="form.from_account_type == 'cash'">
                                    @foreach($cashBoxes as $cb)
                                        <option value="{{ $cb->id }}">{{ $cb->name }}</option>
                                    @endforeach
                                </template>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Cuenta Destino</label>
                            <select x-model="form.to_account_type" name="to_account_type" id="to_type" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                                <option value="bank">Cuenta Bancaria</option>
                                <option value="cash">Caja</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Seleccionar</label>
                            <select x-model="form.to_account_id" name="to_account_id" id="to_account" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                                <template x-if="form.to_account_type == 'bank'">
                                    @foreach($accounts as $acc)
                                        <option value="{{ $acc->id }}">{{ $acc->bank_name }} - {{ $acc->account_number }}</option>
                                    @endforeach
                                </template>
                                <template x-if="form.to_account_type == 'cash'">
                                    @foreach($cashBoxes as $cb)
                                        <option value="{{ $cb->id }}">{{ $cb->name }}</option>
                                    @endforeach
                                </template>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Monto</label>
                            <input x-model="form.amount" type="number" name="amount" step="0.01" min="0.01" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Moneda</label>
                            <select x-model="form.currency" name="currency" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                                <option value="PEN">Soles (S/)</option>
                                <option value="USD">Dólares (USD)</option>
                            </select>
                        </div>
                    </div>
                    <x-input x-model="form.reference" name="reference" label="Referencia" placeholder="N° de operación" />
                    <x-input x-model="form.transfer_date" name="transfer_date" label="Fecha" type="date" required />
                </div>
                <x-slot:footer>
                    <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-transfer')">Cancelar</x-btn>
                    <x-btn variant="primary" size="sm" type="submit" x-text="editMode ? 'Actualizar' : 'Registrar'"></x-btn>
                </x-slot:footer>
            </form>
        </div>
    </x-modal>
@endsection

@push('scripts')
    <script>
        function transferForm() {
            return {
                editMode: false,
                form: {
                    from_account_type: 'bank',
                    from_account_id: '{{ $accounts->first()?->id ?? '' }}',
                    to_account_type: 'bank',
                    to_account_id: '{{ $accounts->count() > 1 ? $accounts->get(1)?->id : ($accounts->first()?->id ?? '') }}',
                    amount: 0,
                    currency: 'PEN',
                    reference: '',
                    transfer_date: '{{ date('Y-m-d') }}',
                },
                get formUrl() {
                    return this.editMode ? '/finance/transfers/' + this.formId : '{{ route('finance.transfers.store') }}';
                },
                init() {
                    window.addEventListener('open-modal-transfer', (e) => {
                        if (e.detail && typeof e.detail === 'object') {
                            this.editMode = true;
                            this.formId = e.detail.id;
                            this.form = {
                                from_account_type: e.detail.from_account_type,
                                from_account_id: e.detail.from_account_id,
                                to_account_type: e.detail.to_account_type,
                                to_account_id: e.detail.to_account_id,
                                amount: e.detail.amount,
                                currency: e.detail.currency,
                                reference: e.detail.reference || '',
                                transfer_date: e.detail.transfer_date ? e.detail.transfer_date.split('T')[0] : '{{ date('Y-m-d') }}'
                            };
                        } else {
                            this.editMode = false;
                            this.form = {
                                from_account_type: 'bank',
                                from_account_id: '{{ $accounts->first()?->id ?? '' }}',
                                to_account_type: 'bank',
                                to_account_id: '{{ $accounts->count() > 1 ? $accounts->get(1)?->id : ($accounts->first()?->id ?? '') }}',
                                amount: 0,
                                currency: 'PEN',
                                reference: '',
                                transfer_date: '{{ date('Y-m-d') }}',
                            };
                        }
                    });
                }
            }
        }
    </script>
@endpush

