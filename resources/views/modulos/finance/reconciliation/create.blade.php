@extends('layouts.app')
@section('title', 'Conciliación Bancaria')
@section('page-header')
    <x-page-header title="Nueva Conciliación">
    </x-page-header>
@endsection
@section('content')
    <div x-data="reconciliationApp({ 
        initialBalance: {{ $stats['initial_balance'] }}, 
        entries: {{ $stats['entries'] }}, 
        exits: {{ $stats['exits'] }}, 
        totalBalance: {{ $stats['total_balance'] }} 
    })">
        {{-- Header Filters --}}
        <div class="flex flex-wrap items-center gap-3 mb-8 bg-white p-4 rounded-2xl border border-surface-100 shadow-sm">
            <div class="relative">
                <form id="filter-form" method="GET" class="flex items-center gap-3">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-primary-50 text-primary-700 rounded-lg border border-primary-100 font-bold text-sm">
                        <x-icon name="building-library" class="w-4 h-4" />
                        <select name="bank_account_id" onchange="this.form.submit()" class="bg-transparent border-none p-0 focus:ring-0 text-sm font-bold cursor-pointer">
                            <option value="">Seleccionar Banco</option>
                            @foreach($bankAccounts as $acc)
                                <option value="{{ $acc->id }}" {{ $bankAccountId == $acc->id ? 'selected' : '' }}>
                                    {{ $acc->bank_name }}
                                </option>
                            @endforeach
                        </select>
                        <x-icon name="chevron-down" class="w-3 h-3" />
                    </div>

                    <div class="flex items-center gap-2 px-3 py-1.5 bg-surface-50 text-surface-700 rounded-lg border border-surface-200 font-medium text-sm">
                        <x-icon name="calendar" class="w-4 h-4 text-surface-400" />
                        <input type="date" name="date_from" value="{{ $dateFrom }}" onchange="this.form.submit()" class="bg-transparent border-none p-0 focus:ring-0 text-sm font-medium w-28 uppercase">
                        <span class="text-surface-300">-</span>
                        <input type="date" name="date_to" value="{{ $dateTo }}" onchange="this.form.submit()" class="bg-transparent border-none p-0 focus:ring-0 text-sm font-medium w-28 uppercase">
                        <x-icon name="chevron-down" class="w-3 h-3 text-surface-400" />
                    </div>
                </form>
            </div>
            
            <div class="ml-auto">
                <x-btn variant="primary" size="md" @click="$dispatch('open-modal-add-statement')" icon="plus" class="shadow-lg shadow-primary-500/20">Agregar Movimiento</x-btn>
            </div>
        </div>

        @if($bankAccountId)
            {{-- Stats Row 1 --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-0 border border-surface-100 rounded-2xl overflow-hidden mb-6 bg-white shadow-sm">
                <div class="p-6 border-r border-surface-100">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs font-bold text-surface-400 uppercase tracking-widest">Saldo anterior</span>
                        <x-icon name="question-mark-circle" class="w-3.5 h-3.5 text-surface-300" />
                    </div>
                    <div class="text-2xl font-black text-surface-800">
                        S/ <span x-text="formatNumber(initialBalance)"></span>
                    </div>
                </div>
                <div class="p-6 border-r border-surface-100 relative group">
                    <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-white border border-surface-100 rounded-full flex items-center justify-center text-surface-300 font-bold text-xs ring-4 ring-surface-50/50">−</div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs font-bold text-red-400 uppercase tracking-widest">Salidas</span>
                    </div>
                    <div class="text-2xl font-black text-surface-800">
                        S/ <span x-text="formatNumber(exits)"></span>
                    </div>
                </div>
                <div class="p-6 relative">
                    <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-white border border-surface-100 rounded-full flex items-center justify-center text-surface-300 font-bold text-xs ring-4 ring-surface-50/50">+</div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs font-bold text-green-500 uppercase tracking-widest">Entradas</span>
                    </div>
                    <div class="text-2xl font-black text-surface-800">
                        S/ <span x-text="formatNumber(entries)"></span>
                    </div>
                </div>
            </div>

            {{-- Stats Row 2 --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-0 border border-surface-100 rounded-2xl overflow-hidden mb-8 bg-white shadow-sm">
                <div class="p-6 border-r border-surface-100">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-xs font-bold text-surface-400 uppercase tracking-widest">Saldo bancario</span>
                        <x-icon name="question-mark-circle" class="w-3.5 h-3.5 text-surface-300" />
                    </div>
                    <div class="flex items-center gap-2 bg-surface-50 border border-surface-200 rounded-xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary-500/20 transition-all">
                        <span class="text-surface-400 font-bold">S/</span>
                        <input type="number" step="0.01" x-model.number="bankBalance" class="bg-transparent border-none p-0 focus:ring-0 text-lg font-black text-surface-800 w-full placeholder-surface-300" placeholder="0.00">
                    </div>
                </div>
                <div class="p-6 border-r border-surface-100">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs font-bold text-surface-400 uppercase tracking-widest">Saldo total</span>
                        <x-icon name="question-mark-circle" class="w-3.5 h-3.5 text-surface-300" />
                    </div>
                    <div class="text-2xl font-black text-surface-800 pt-3">
                        S/ <span x-text="formatNumber(calculateTotalBalance())"></span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs font-bold text-surface-400 uppercase tracking-widest">Diferencia</span>
                    </div>
                    <div class="flex items-center gap-3 pt-3">
                        <div class="text-2xl font-black" :class="calculateDifference() === 0 ? 'text-green-600' : 'text-red-500'">
                            S/ <span x-text="formatNumber(calculateDifference())"></span>
                        </div>
                        <template x-if="calculateDifference() !== 0">
                            <x-icon name="exclamation-circle" class="w-6 h-6 text-red-500 animate-pulse" />
                        </template>
                        <template x-if="calculateDifference() === 0">
                            <x-icon name="check-circle" class="w-6 h-6 text-green-500" />
                        </template>
                    </div>
                </div>
            </div>

            {{-- Información adicional --}}
            <form action="{{ route('finance.reconciliation.store') }}" method="POST" @submit="injectStatementIds($el)">
                @csrf
                <input type="hidden" name="bank_account_id" value="{{ $bankAccountId }}">
                <input type="hidden" name="start_date" value="{{ $dateFrom }}">
                <input type="hidden" name="end_date" value="{{ $dateTo }}">
                <input type="hidden" name="initial_balance" :value="initialBalance">
                <input type="hidden" name="final_balance" :value="calculateTotalBalance()">
                <input type="hidden" name="bank_balance" :value="bankBalance">
                <input type="hidden" name="difference" :value="calculateDifference()">
                {{-- Inject statement IDs on submit --}}
                <div id="statement-ids-container"></div>

                <x-card title="Información adicional" class="mb-8 !rounded-2xl border border-surface-100 shadow-sm">
                    <p class="text-sm text-surface-400 mb-6 font-medium">Completa estos valores una vez seleccionadas todas las transacciones que deseas conciliar.</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-bold text-surface-600 mb-2">Gastos bancarios</label>
                            <div class="flex items-center gap-2 bg-white border border-surface-200 rounded-xl px-4 py-2.5 focus-within:border-primary-400 transition-all">
                                <span class="text-surface-400 text-sm font-bold">S/</span>
                                <input x-model.number="adjustments.gastos" type="number" step="0.01" class="bg-transparent border-none p-0 focus:ring-0 text-sm font-bold text-surface-800 w-full" placeholder="0.00">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-surface-600 mb-2">Impuestos bancarios</label>
                            <div class="flex items-center gap-2 bg-white border border-surface-200 rounded-xl px-4 py-2.5 focus-within:border-primary-400 transition-all">
                                <span class="text-surface-400 text-sm font-bold">S/</span>
                                <input x-model.number="adjustments.impuestos" type="number" step="0.01" class="bg-transparent border-none p-0 focus:ring-0 text-sm font-bold text-surface-800 w-full" placeholder="0.00">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-surface-600 mb-2">Entradas bancarias</label>
                            <div class="flex items-center gap-2 bg-white border border-surface-200 rounded-xl px-4 py-2.5 focus-within:border-primary-400 transition-all">
                                <span class="text-surface-400 text-sm font-bold">S/</span>
                                <input x-model.number="adjustments.entradas" type="number" step="0.01" class="bg-transparent border-none p-0 focus:ring-0 text-sm font-bold text-surface-800 w-full" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end p-4 border-t border-surface-100 mt-4 bg-surface-50/50 -mx-6 -mb-6">
                        <button type="submit" id="btn-finalizar"
                            class="inline-flex items-center justify-center gap-2 px-12 py-3 rounded-xl font-bold bg-primary-600 text-white hover:bg-primary-700 shadow-xl shadow-primary-500/30 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
                            :disabled="calculateDifference() !== 0 || bankBalance === null">
                            Finalizar Conciliación
                        </button>
                    </div>
                </x-card>
            </form>

            {{-- Table area --}}
            <x-card :padding="false" class="!rounded-2xl border border-surface-100 shadow-sm overflow-hidden mb-12">
                <div class="flex items-center justify-between px-6 py-4 border-b border-surface-100 bg-surface-50/30">
                    <h3 class="text-xs font-black uppercase text-surface-400 tracking-tighter">Movimientos del Banco</h3>
                    <button onclick="window.location.reload()" class="flex items-center gap-2 text-xs font-bold text-surface-500 hover:text-primary-600 transition-colors">
                        <x-icon name="arrow-path" class="w-4 h-4" /> Actualizar datos
                    </button>
                </div>
                
                <div class="overflow-x-auto" x-data="reconciliationTable()">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-surface-50 border-b border-surface-100 text-surface-500 text-[10px] uppercase tracking-widest font-bold">
                                <th class="px-6 py-4 w-10"><input type="checkbox" id="check-all" class="rounded border-surface-300 text-primary-600" onchange="toggleAll(this)"></th>
                                <th class="px-6 py-4">Fecha / Referencia</th>
                                <th class="px-6 py-4">Descripción del Banco</th>
                                <th class="px-6 py-4 text-right">Monto</th>
                                <th class="px-6 py-4 text-center">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-100">
                            @forelse($bankStatements as $statement)
                                <tr class="hover:bg-surface-50/50 transition-colors" id="row-{{ $statement->id }}">
                                    <td class="px-6 py-4">
                                        <input type="checkbox" name="stmt_check[]" value="{{ $statement->id }}"
                                            class="stmt-checkbox rounded border-surface-300 text-primary-600"
                                            {{ $statement->is_reconciled ? 'checked disabled' : '' }}>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-surface-800">{{ $statement->date->format('d/m/Y') }}</div>
                                        <div class="text-[10px] text-surface-400 font-mono mt-0.5">REF: {{ $statement->reference ?? '---' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-surface-700 leading-tight">{{ $statement->description }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-right font-black {{ $statement->amount < 0 ? 'text-red-500' : 'text-green-600' }}">
                                        {{ number_format($statement->amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-center" colspan="1">
                                        @if($statement->is_reconciled)
                                            <div class="flex flex-col items-center gap-1 group">
                                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-widest">
                                                    <x-icon name="check-circle" class="w-3 h-3" /> Conciliado
                                                </span>
                                                <button @click="unreconcile({{ $statement->id }})" class="text-[9px] text-red-400 hover:text-red-600 underline font-extrabold transition-opacity">Deshacer</button>
                                            </div>
                                        @else
                                            <button 
                                                @click="openMatching({{ $statement->id }}, '{{ $statement->description }}', {{ $statement->amount }})"
                                                class="px-5 py-2 rounded-xl border-2 border-primary-100 text-primary-600 text-xs font-black hover:bg-primary-600 hover:text-white hover:border-primary-600 transition-all active:scale-95 shadow-sm"
                                            >
                                                Conciliar
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-24 text-center">
                                        <div class="flex flex-col items-center gap-4">
                                            <div class="w-16 h-16 rounded-3xl bg-surface-50 flex items-center justify-center rotate-3 border border-surface-100">
                                                <x-icon name="document-magnifying-glass" class="w-8 h-8 text-surface-300" />
                                            </div>
                                            <h4 class="text-lg font-black text-surface-800">¡Aún no has registrado una transacción en este banco!</h4>
                                            <p class="text-sm text-surface-400 max-w-xs">Comienza cargando tu extracto bancario o registrando movimientos manualmente.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        @else
            <div class="flex flex-col items-center justify-center py-32 bg-white rounded-[2.5rem] border border-surface-100 shadow-xl shadow-surface-200/50">
                <div class="w-24 h-24 rounded-[2rem] bg-primary-50 flex items-center justify-center mb-8 rotate-12 border border-primary-100">
                    <x-icon name="banknotes" class="w-12 h-12 text-primary-400" />
                </div>
                <h3 class="text-2xl font-black text-surface-800 mb-3 tracking-tight">Conciliación Bancaria</h3>
                <p class="text-base text-surface-400 max-w-sm text-center font-medium leading-relaxed">
                    Selecciona una cuenta bancaria y el periodo de tiempo para comenzar a conciliar tus movimientos inteligentes.
                </p>
            </div>
        @endif

        {{-- Add Statement Modal & Matching Modal (kept from before but consistent with new style) --}}
        <x-modal id="add-statement" title="Nuevo Movimiento Bancario" size="md">
            <form action="{{ route('finance.reconciliation.store_statement') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="bank_account_id" value="{{ $bankAccountId }}">
                <div class="grid grid-cols-2 gap-4">
                    <x-input name="date" label="Fecha" type="date" required value="{{ date('Y-m-d') }}" />
                    <x-input name="amount" label="Monto" type="number" step="0.01" required placeholder="0.00" helper="Usa valores negativos para egresos" />
                </div>
                <x-input name="description" label="Descripción del Banco" required placeholder="Ej: Pago de Factura 123..." />
                <x-input name="reference" label="Referencia (Opcional)" placeholder="Ej: N° de operación" />
                
                <x-slot:footer>
                    <div class="flex justify-end gap-3 w-full">
                        <x-btn variant="outline" size="md" @click="$dispatch('close-modal-add-statement')">Cancelar</x-btn>
                        <x-btn variant="primary" size="md" type="submit" class="!px-8">Guardar Movimiento</x-btn>
                    </div>
                </x-slot:footer>
            </form>
        </x-modal>

        <x-modal id="matching" title="Conciliar Movimiento" size="lg">
            <div class="space-y-6" x-data="matchingLogic()">
                <div class="bg-primary-50 p-5 rounded-2xl border border-primary-100">
                    <h4 class="text-[10px] uppercase font-black text-primary-600 tracking-widest mb-3">Movimiento Bancario</h4>
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="text-base font-black text-primary-900" x-text="matchData.description"></div>
                        </div>
                        <div class="text-2xl font-black" :class="matchData.amount < 0 ? 'text-red-500' : 'text-green-600'" x-text="'S/ ' + formatNumber(matchData.amount)"></div>
                    </div>
                </div>

                <div>
                    <h4 class="text-[10px] uppercase font-black text-surface-400 tracking-widest mb-4 flex items-center gap-2">
                         Coincidencias encontradas
                    </h4>
                    
                    <div class="space-y-3 max-h-[350px] overflow-y-auto pr-2 custom-scrollbar">
                        <template x-if="matches.length === 0">
                            <div class="py-14 text-center border-2 border-dashed border-surface-100 rounded-2xl">
                                <x-icon name="magnifying-glass" class="w-10 h-10 text-surface-200 mx-auto mb-4" />
                                <p class="text-sm font-bold text-surface-400">Buscando coincidencias exactas...</p>
                            </div>
                        </template>

                        <template x-for="match in matches" :key="match.id">
                            <div @click="confirmMatch(match)" class="flex items-center justify-between p-4 bg-white border border-surface-100 rounded-2xl hover:border-primary-400 hover:shadow-lg hover:shadow-primary-500/5 transition-all cursor-pointer group active:scale-[0.98]">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 group-hover:bg-primary-600 group-hover:text-white transition-all transform group-hover:rotate-6">
                                        <x-icon x-show="match.type === 'payment'" name="banknotes" class="w-6 h-6" />
                                        <x-icon x-show="match.type === 'transfer'" name="arrow-right-left" class="w-6 h-6" />
                                    </div>
                                    <div>
                                        <div class="text-sm font-black text-surface-800 group-hover:text-primary-600 transition-colors" x-text="match.description"></div>
                                        <div class="text-[10px] font-bold text-surface-400" x-text="match.date + ' • ' + (match.type === 'payment' ? 'PAGO' : 'TRANSFERENCIA')"></div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-base font-black text-surface-900" x-text="'S/ ' + formatNumber(match.amount)"></div>
                                    <div class="text-[10px] font-black text-primary-500 animate-pulse transition-opacity">¡VINCULAR AHORA!</div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </x-modal>
    </div>
@endsection

@push('scripts')
    <script>
        function reconciliationApp(config) {
            return {
                initialBalance: config.initialBalance,
                entries: config.entries,
                exits: config.exits,
                bankBalance: null,
                adjustments: {
                    gastos: 0,
                    impuestos: 0,
                    entradas: 0
                },
                
                formatNumber(val) {
                    return new Intl.NumberFormat('es-PE', { minimumFractionDigits: 2 }).format(val || 0);
                },

                calculateTotalBalance() {
                    return this.initialBalance + this.entries - this.exits + (this.adjustments.entradas - this.adjustments.gastos - this.adjustments.impuestos);
                },

                calculateDifference() {
                    if (this.bankBalance === null) return 0;
                    return this.bankBalance - this.calculateTotalBalance();
                }
            }
        }

        function reconciliationTable() {
            return {
                matchData: { id: null, description: '', amount: 0 },
                matches: [],

                async openMatching(id, description, amount) {
                    this.matchData = { id, description, amount };
                    this.matches = [];
                    this.$dispatch('open-modal-matching');
                    
                    try {
                        const response = await fetch('{{ route('finance.reconciliation.search_matches') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ id })
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.matches = data.matches;
                        }
                    } catch (error) { console.error(error); }
                },

                async confirmMatch(match) {
                    if (!confirm(`¿Vincular con este movimiento de S/ ${match.amount}?`)) return;
                    try {
                        const response = await fetch('{{ route('finance.reconciliation.reconcile') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ 
                                statement_id: this.matchData.id,
                                match_id: match.id,
                                match_type: match.type
                            })
                        });
                        if ((await response.json()).success) window.location.reload();
                    } catch (error) { console.error(error); }
                },

                async unreconcile(id) {
                    if (!confirm('¿Deshacer conciliación?')) return;
                    try {
                        const response = await fetch('{{ route('finance.reconciliation.unreconcile') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ id })
                        });
                        if ((await response.json()).success) window.location.reload();
                    } catch (error) { console.error(error); }
                }
            }
        }
        
        // Helper for matching modal animations/mapping
        function matchingLogic() {
            return {
                formatNumber(val) {
                    return new Intl.NumberFormat('es-PE', { minimumFractionDigits: 2 }).format(val || 0);
                }
            }
        }

        // Toggle all statement checkboxes
        function toggleAll(master) {
            document.querySelectorAll('.stmt-checkbox:not(:disabled)').forEach(cb => {
                cb.checked = master.checked;
            });
        }

        // Inject bank_statement_ids[] hidden inputs before submit
        function injectStatementIds(form) {
            const container = document.getElementById('statement-ids-container');
            container.innerHTML = '';
            document.querySelectorAll('.stmt-checkbox:checked').forEach(cb => {
                const inp = document.createElement('input');
                inp.type  = 'hidden';
                inp.name  = 'bank_statement_ids[]';
                inp.value = cb.value;
                container.appendChild(inp);
            });
        }
    </script>
@endpush

