@extends('layouts.app')
@section('title', 'Bancos')

@section('page-header')
    <x-page-header title="Bancos" description="Controla los movimientos de dinero con tus cuentas de banco, efectivo y tarjetas de crédito.">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-right-left" @click="$dispatch('open-modal-transfer')">Transferir</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-bank-account')">Agregar banco</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    {{-- Widgets Section --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-widget title="Bancos y Efectivo" :value="'S/ ' . number_format($counts['total_balance'], 2)" icon="banknotes" color="success" />
        <x-widget title="Cuentas en Soles" :value="'S/ ' . number_format($counts['pen'], 2)" icon="currency-dollar" color="primary" />
        <x-widget title="Cuentas en Dólares" :value="'$ ' . number_format($counts['usd'], 2)" icon="currency-euro" color="warning" />
        <x-widget title="Deuda Tarjetas" :value="'S/ ' . number_format($counts['credit_debt'], 2)" icon="credit-card" color="danger" />
    </div>

    {{-- Search & Actions Section --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-4">
        <div class="relative w-full max-w-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <x-icon name="magnifying-glass" class="w-4 h-4 text-surface-400" />
            </div>
            <input type="text" 
                name="search" 
                value="{{ $search }}"
                placeholder="Buscar bancos..." 
                class="block w-full pl-10 pr-3 py-2 px-3 bg-white border border-surface-200 rounded-lg text-sm placeholder-surface-400 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-all"
                onkeyup="if(event.key === 'Enter') window.location.href = '?search=' + this.value">
        </div>
        <button onclick="window.location.reload()" class="flex items-center gap-2 text-surface-500 hover:text-primary-600 text-sm font-medium transition-colors">
            <x-icon name="arrow-path" class="w-4 h-4" />
            Actualizar datos
        </button>
    </div>

    {{-- Accounts Table Card --}}
    <x-card :padding="false" class="!rounded-xl border border-surface-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-surface-50 border-b border-surface-100 text-surface-500 text-xs uppercase tracking-wider font-semibold">
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Tipo de cuenta</th>
                        <th class="px-6 py-4">Número de cuenta</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4 text-right">Saldo</th>
                        <th class="px-6 py-4 text-right w-24">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100">
                    @forelse($accounts as $account)
                        <tr class="hover:bg-surface-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-surface-50 border border-surface-100 flex items-center justify-center text-surface-600">
                                        @if($account->account_type === 'credit_card')
                                            <x-icon name="credit-card" class="w-5 h-5" />
                                        @elseif($account->account_type === 'cash')
                                            <x-icon name="banknotes" class="w-5 h-5" />
                                        @else
                                            <x-icon name="building-library" class="w-5 h-5" />
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('finance.bank.show', $account) }}" class="text-sm font-bold text-surface-800 hover:text-primary-600 transition-colors">{{ $account->bank_name }}</a>
                                        @if($account->description)
                                            <div class="text-xs text-surface-400 truncate max-w-[150px]">{{ $account->description }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $typeLabels = [
                                        'bank' => ['icon' => 'building-library', 'label' => 'Banco'],
                                        'credit_card' => ['icon' => 'credit-card', 'label' => 'Tarjeta de crédito'],
                                        'debit_card' => ['icon' => 'credit-card', 'label' => 'Tarjeta de débito'],
                                        'cash' => ['icon' => 'banknotes', 'label' => 'Efectivo / Caja'],
                                    ];
                                    $typeInfo = $typeLabels[$account->account_type] ?? ['icon' => 'building-library', 'label' => ucfirst($account->account_type)];
                                @endphp
                                <div class="flex items-center gap-2 text-sm text-surface-600">
                                    <x-icon :name="$typeInfo['icon']" class="w-4 h-4 opacity-50" />
                                    {{ $typeInfo['label'] }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-surface-600 font-mono tracking-tight">{{ $account->account_number ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-surface-500">
                                <x-badge text="Activo" color="success" />
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="text-sm font-bold {{ $account->account_type === 'credit_card' ? 'text-red-600' : 'text-primary-600' }}">
                                    {{ $account->currency === 'USD' ? '$ ' : 'S/ ' }}{{ number_format($account->current_balance, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1 transition-all">
                                    <a href="{{ route('finance.bank.show', $account) }}" class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-primary-600 transition-colors">
                                        <x-icon name="eye" class="w-4 h-4" />
                                    </a>
                                    <button @click="$dispatch('open-modal-bank-account', {{ json_encode($account) }})" class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-primary-600 transition-colors">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                    </button>
                                    <form action="{{ route('finance.bank.destroy', $account) }}" method="POST" onsubmit="return confirm('¿Eliminar esta cuenta?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors">
                                            <x-icon name="trash" class="w-4 h-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-full bg-surface-50 flex items-center justify-center">
                                        <x-icon name="building-library" class="w-8 h-8 text-surface-300" />
                                    </div>
                                    <div class="text-surface-500 font-medium">No hay cuentas bancarias registradas.</div>
                                    <x-btn variant="outline" size="sm" @click="$dispatch('open-modal-bank-account')">Añadir la primera cuenta</x-btn>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($accounts instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="px-6 border-t border-surface-100">
                <x-pagination :paginator="$accounts" />
            </div>
        @endif
    </x-card>

    {{-- Bank Account Modal --}}
    <div x-data="bankAccountForm()">
        <x-modal id="bank-account" title="Cuenta Bancaria" size="md">
            <form :action="formUrl" method="POST" id="bank-form">
                @csrf
                <template x-if="editMode">
                    @method('PUT')
                </template>
                
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-1">
                            <x-input x-model="form.bank_name" name="bank_name" label="Nombre de la cuenta" placeholder="Ej: BCP Soles" required />
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Tipo de cuenta</label>
                            <select x-model="form.account_type" name="account_type" required class="w-full rounded-lg border border-surface-200 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none transition-all">
                                <option value="bank">Banco</option>
                                <option value="credit_card">Tarjeta de crédito</option>
                                <option value="debit_card">Tarjeta de débito</option>
                                <option value="cash">Efectivo / Caja</option>
                            </select>
                        </div>
                        
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Moneda</label>
                            <select x-model="form.currency" name="currency" required class="w-full rounded-lg border border-surface-200 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none transition-all">
                                <option value="PEN">Soles (PEN)</option>
                                <option value="USD">Dólares (USD)</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <x-input x-model="form.account_number" name="account_number" label="Número de cuenta" placeholder="000-000000000-0" />
                        </div>

                        <div class="sm:col-span-1">
                            <x-input x-model="form.initial_balance" name="initial_balance" label="Saldo inicial" type="number" step="0.01" required />
                        </div>

                        <div class="sm:col-span-1">
                            <x-input x-model="form.initial_balance_date" name="initial_balance_date" label="Fecha de saldo inicial" type="date" required />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Descripción</label>
                            <textarea x-model="form.description" name="description" rows="2" class="w-full rounded-lg border border-surface-200 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none transition-all" placeholder="Opcional..."></textarea>
                        </div>
                    </div>
                </div>
            </form>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-3 w-full">
                    <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-bank-account')">Cancelar</x-btn>
                    <x-btn variant="primary" size="sm" type="submit" form="bank-form">
                        <span x-text="editMode ? 'Actualizar' : 'Guardar'"></span>
                    </x-btn>
                </div>
            </x-slot:footer>
        </x-modal>
    </div>

    {{-- Transfer Modal --}}
    <div x-data="transferForm()">
        <x-modal id="transfer" title="Nueva Transferencia" size="md">
            <form action="{{ route('finance.transfers.store') }}" method="POST" id="transfer-form" class="space-y-6">
                @csrf
                
                {{-- Amount and Date section --}}
                <div class="bg-primary-50 px-6 py-8 rounded-2xl border border-primary-100/50 text-center">
                    <label class="block text-xs font-bold text-primary-600 uppercase tracking-widest mb-3">Monto a transferir</label>
                    <div class="flex items-center justify-center gap-2 mb-2">
                        <span class="text-3xl font-bold text-primary-500" x-text="form.currency === 'USD' ? '$' : 'S/' "></span>
                        <input type="number" name="amount" x-model="form.amount" step="0.01" required placeholder="0.00"
                            class="bg-transparent border-none text-5xl font-black text-primary-900 w-48 text-center focus:ring-0 placeholder-primary-200">
                    </div>
                    <div class="flex items-center justify-center gap-4 mt-4">
                        <select x-model="form.currency" name="currency" class="bg-white border border-primary-200 rounded-lg px-2 py-1 text-xs font-bold text-primary-700 focus:ring-2 focus:ring-primary-500/20 outline-none">
                            <option value="PEN">Soles (PEN)</option>
                            <option value="USD">Dólares (USD)</option>
                        </select>
                        <input type="date" x-model="form.transfer_date" name="transfer_date" required 
                            class="bg-white border border-primary-200 rounded-lg px-2 py-1 text-xs font-medium text-surface-600 focus:ring-2 focus:ring-primary-500/20 outline-none">
                    </div>
                </div>

                {{-- Accounts Section --}}
                <div class="grid grid-cols-1 gap-6">
                    {{-- Origin account --}}
                    <div class="relative">
                        <label class="block text-xs font-bold text-surface-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                            <span class="w-6 h-px bg-surface-100"></span>
                            Origen (Desde)
                        </label>
                        <div class="relative flex items-center">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <x-icon name="arrow-up-circle" class="w-5 h-5 text-primary-500" />
                            </div>
                            <select x-model="from_account" required class="w-full pl-10 pr-3 py-3 bg-white border border-surface-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none transition-all shadow-sm font-medium">
                                <option value="">Selecciona cuenta origen...</option>
                                <optgroup label="Bancos">
                                    @foreach($allAccounts as $acc)
                                        <option value="bank:{{ $acc->id }}">{{ $acc->bank_name }} ({{ $acc->currency }})</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Cajas">
                                    @foreach($cashBoxes as $cb)
                                        <option value="cash:{{ $cb->id }}">{{ $cb->name }} (PEN)</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    {{-- Destination account --}}
                    <div class="relative">
                        <label class="block text-xs font-bold text-surface-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                            <span class="w-6 h-px bg-surface-100"></span>
                            Destino (Hacia)
                        </label>
                        <div class="relative flex items-center">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <x-icon name="arrow-down-circle" class="w-5 h-5 text-green-500" />
                            </div>
                            <select x-model="to_account" required class="w-full pl-10 pr-3 py-3 bg-white border border-surface-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none transition-all shadow-sm font-medium">
                                <option value="">Selecciona cuenta destino...</option>
                                <optgroup label="Bancos">
                                    @foreach($allAccounts as $acc)
                                        <option value="bank:{{ $acc->id }}">{{ $acc->bank_name }} ({{ $acc->currency }})</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Cajas">
                                    @foreach($cashBoxes as $cb)
                                        <option value="cash:{{ $cb->id }}">{{ $cb->name }} (PEN)</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Hidden inputs --}}
                <input type="hidden" name="from_account_type" :value="from_account.split(':')[0] || ''">
                <input type="hidden" name="from_account_id" :value="from_account.split(':')[1] || ''">
                <input type="hidden" name="to_account_type" :value="to_account.split(':')[0] || ''">
                <input type="hidden" name="to_account_id" :value="to_account.split(':')[1] || ''">

                {{-- Reference --}}
                <div class="pt-2 border-t border-surface-50">
                    <x-input x-model="form.reference" name="reference" label="Referencia o N° Operación" placeholder="Ej: TRF-000123" icon="tag" />
                </div>
            </form>
            <x-slot:footer>
                <div class="flex items-center justify-end gap-3 w-full">
                    <x-btn variant="outline" size="md" @click="$dispatch('close-modal-transfer')">Cancelar</x-btn>
                    <x-btn variant="primary" size="md" type="submit" form="transfer-form" class="!px-8">
                        Transferir ahora
                    </x-btn>
                </div>
            </x-slot:footer>
        </x-modal>
    </div>
@endsection

@push('scripts')
    <script>
        function bankAccountForm() {
            return {
                editMode: false,
                form: {
                    id: null,
                    bank_name: '',
                    account_number: '',
                    account_type: 'bank',
                    currency: 'PEN',
                    initial_balance: 0,
                    initial_balance_date: new Date().toISOString().split('T')[0],
                    description: ''
                },
                get formUrl() {
                    return this.editMode ? '/bank/' + this.form.id : '{{ route('finance.bank.store') }}';
                },
                init() {
                    window.addEventListener('open-modal-bank-account', (event) => {
                        if (event.detail && event.detail.id) {
                            this.editMode = true;
                            this.form = {
                                id: event.detail.id,
                                bank_name: event.detail.bank_name,
                                account_number: event.detail.account_number,
                                account_type: event.detail.account_type,
                                currency: event.detail.currency,
                                initial_balance: event.detail.initial_balance,
                                initial_balance_date: (event.detail.initial_balance_date || '').split('T')[0],
                                description: event.detail.description
                            };
                        } else {
                            this.editMode = false;
                            this.form = {
                                id: null,
                                bank_name: '',
                                account_number: '',
                                account_type: 'bank',
                                currency: 'PEN',
                                initial_balance: 0,
                                initial_balance_date: new Date().toISOString().split('T')[0],
                                description: ''
                            };
                        }
                    });
                }
            }
        }

        function transferForm() {
            return {
                from_account: '',
                to_account: '',
                form: {
                    amount: 0,
                    currency: 'PEN',
                    transfer_date: new Date().toISOString().split('T')[0],
                    reference: '',
                    notes: ''
                },
                init() {
                    window.addEventListener('open-modal-transfer', () => {
                        this.from_account = '';
                        this.to_account = '';
                        this.form = {
                            amount: 0,
                            currency: 'PEN',
                            transfer_date: new Date().toISOString().split('T')[0],
                            reference: '',
                            notes: ''
                        };
                    });
                }
            }
        }
    </script>
@endpush

