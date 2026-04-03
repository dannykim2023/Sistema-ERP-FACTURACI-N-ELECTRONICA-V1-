@extends('layouts.app')
@section('title', 'Detalle de Cuenta - ' . $bankAccount->bank_name)

@section('page-header')
    <x-page-header :title="$bankAccount->bank_name" :description="($bankAccount->account_number ?? 'Sin número de cuenta') . ' • ' . $bankAccount->currency">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" route="finance.bank.index">Volver</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    {{-- Summary Widgets --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <x-widget title="Saldo Actual" :value="($bankAccount->currency === 'USD' ? '$ ' : 'S/ ') . number_format($bankAccount->current_balance, 2)" icon="banknotes" color="primary" />
        <x-widget title="Número de Cuenta" :value="$bankAccount->account_number ?? 'No asignado'" icon="finger-print" color="surface-400" />
        <x-widget title="Tipo de Cuenta" :value="[
            'bank' => 'Banco',
            'credit_card' => 'Tarjeta de Crédito',
            'debit_card' => 'Tarjeta de Débito',
            'cash' => 'Efectivo / Caja'
        ][$bankAccount->account_type] ?? 'Banco'" icon="credit-card" color="warning" />
        <x-widget title="Saldo Inicial" :value="($bankAccount->currency === 'USD' ? '$ ' : 'S/ ') . number_format($bankAccount->initial_balance, 2)" icon="arrow-up-circle" color="success" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Side Info --}}
        <div class="lg:col-span-1 space-y-6">
            <x-card title="Información Detallada" class="!rounded-xl shadow-sm border border-surface-100">
                <div class="space-y-6">
                    <div class="flex items-center justify-between p-3 rounded-xl bg-surface-50 border border-surface-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-white border border-surface-200 flex items-center justify-center text-primary-500">
                                <x-icon name="currency-dollar" class="w-6 h-6" />
                            </div>
                            <div>
                                <div class="text-[10px] text-surface-400 font-bold uppercase tracking-wider">Moneda</div>
                                <div class="text-sm font-bold text-surface-800">{{ $bankAccount->currency === 'USD' ? 'Dólares (USD)' : 'Soles (PEN)' }}</div>
                            </div>
                        </div>
                        <x-badge :text="$bankAccount->currency" color="primary" />
                    </div>

                    <div class="space-y-4 px-1">
                        <div>
                            <div class="text-xs text-surface-400 font-medium mb-1">Descripción / Notas</div>
                            <p class="text-sm text-surface-600 leading-relaxed italic">
                                {{ $bankAccount->description ?: 'No hay descripción adicional para esta cuenta.' }}
                            </p>
                        </div>
                        
                        <div class="pt-4 border-t border-surface-50">
                            <div class="text-xs text-surface-400 font-medium mb-2">Acciones rápidas</div>
                            <div class="grid grid-cols-2 gap-2">
                                <x-btn variant="outline" size="xs" class="w-full" @click="$dispatch('open-modal-bank-account', {{ $bankAccount->toJson() }})">Editar</x-btn>
                                <x-btn variant="primary" size="xs" class="w-full" @click="$dispatch('open-modal-transfer')">Transferir</x-btn>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>

        {{-- Movements History --}}
        <div class="lg:col-span-2">
            <x-card :padding="false" title="Historial de Movimientos" class="!rounded-xl border border-surface-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-surface-50 border-b border-surface-100 text-surface-500 text-[10px] uppercase tracking-widest font-bold">
                                <th class="px-6 py-4">Fecha / Tipo</th>
                                <th class="px-6 py-4">Concepto / Referencia</th>
                                <th class="px-6 py-4 text-right">Monto</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-100">
                            @forelse($movements as $mov)
                                <tr class="hover:bg-surface-50/50 transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-surface-800 mb-0.5">{{ $mov['date']?->format('d M, Y') ?? '-' }}</div>
                                        <div class="flex items-center gap-1.5">
                                            @php
                                                $mvColor = $mov['amount'] < 0 ? 'danger' : 'success';
                                                $mvIcon = $mov['amount'] < 0 ? 'arrow-small-down' : 'arrow-small-up';
                                            @endphp
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-{{ $mvColor == 'danger' ? 'red' : 'green' }}-50 text-[10px] font-bold text-{{ $mvColor == 'danger' ? 'red' : 'green' }}-600 uppercase">
                                                <x-icon :name="$mvIcon" class="w-3 h-3" />
                                                {{ $mov['type'] }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-surface-700 leading-tight">{{ $mov['concept'] }}</div>
                                        <div class="text-[10px] text-surface-400 font-mono mt-1 opacity-70 group-hover:opacity-100 transition-opacity">
                                            REF: {{ $mov['ref'] }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="text-sm font-black {{ $mov['amount'] < 0 ? 'text-red-500' : 'text-green-600' }}">
                                            {{ $bankAccount->currency === 'USD' ? '$ ' : 'S/ ' }}{{ number_format(abs($mov['amount']), 2) }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="w-12 h-12 rounded-full bg-surface-50 flex items-center justify-center">
                                                <x-icon name="document-magnifying-glass" class="w-6 h-6 text-surface-300" />
                                            </div>
                                            <div class="text-sm text-surface-400">No hay movimientos registrados para esta cuenta.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
    </div>
@endsection
