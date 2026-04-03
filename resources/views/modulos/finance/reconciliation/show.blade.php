@extends('layouts.app')
@section('title', 'Detalle de Conciliación')

@section('page-header')
    <x-page-header
        title="Conciliación Bancaria"
        :description="$reconciliation->bankAccount->bank_name . ' · ' . $reconciliation->start_date->format('d M') . ' – ' . $reconciliation->end_date->format('d M, Y')">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('finance.reconciliation.index') }}">Volver</x-btn>
            <form action="{{ route('finance.reconciliation.destroy', $reconciliation) }}" method="POST"
                  onsubmit="return confirm('¿Eliminar esta conciliación de forma permanente?')">
                @csrf @method('DELETE')
                <x-btn variant="danger" size="sm" icon="trash" type="submit">Eliminar</x-btn>
            </form>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    {{-- Flash --}}
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl text-sm font-bold shadow-sm">
            <x-icon name="check-circle" class="w-5 h-5 shrink-0" />
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        {{-- ─── Left column: KPIs + Transactions ─── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- KPI Row 1: Saldo Anterior · Salidas · Entradas --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-0 border border-surface-100 rounded-2xl overflow-hidden bg-white shadow-sm">
                <div class="p-6 sm:border-r border-surface-100">
                    <p class="text-[10px] font-bold text-surface-400 uppercase tracking-widest mb-2">Saldo Anterior</p>
                    <p class="text-2xl font-black text-surface-800">
                        S/ {{ number_format($reconciliation->initial_balance, 2) }}
                    </p>
                </div>
                <div class="p-6 sm:border-r border-surface-100 relative">
                    <div class="hidden sm:flex absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-white border border-surface-100 rounded-full items-center justify-center text-surface-300 font-bold text-xs ring-4 ring-surface-50/50">−</div>
                    <p class="text-[10px] font-bold text-red-400 uppercase tracking-widest mb-2">Salidas</p>
                    <p class="text-2xl font-black text-surface-800">S/ {{ number_format($summary['exits'], 2) }}</p>
                </div>
                <div class="p-6 relative">
                    <div class="hidden sm:flex absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-white border border-surface-100 rounded-full items-center justify-center text-surface-300 font-bold text-xs ring-4 ring-surface-50/50">+</div>
                    <p class="text-[10px] font-bold text-green-500 uppercase tracking-widest mb-2">Entradas</p>
                    <p class="text-2xl font-black text-surface-800">S/ {{ number_format($summary['entries'], 2) }}</p>
                </div>
            </div>

            {{-- KPI Row 2: Saldo Bancario · Saldo Total · Diferencia --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-0 border border-surface-100 rounded-2xl overflow-hidden bg-white shadow-sm">
                <div class="p-6 sm:border-r border-surface-100">
                    <p class="text-[10px] font-bold text-surface-400 uppercase tracking-widest mb-2">Saldo Bancario</p>
                    <p class="text-2xl font-black text-primary-600">S/ {{ number_format($reconciliation->bank_balance, 2) }}</p>
                </div>
                <div class="p-6 sm:border-r border-surface-100">
                    <p class="text-[10px] font-bold text-surface-400 uppercase tracking-widest mb-2">Saldo Total</p>
                    <p class="text-2xl font-black text-surface-800">S/ {{ number_format($reconciliation->final_balance, 2) }}</p>
                </div>
                <div class="p-6">
                    <p class="text-[10px] font-bold text-surface-400 uppercase tracking-widest mb-2">Diferencia</p>
                    <div class="flex items-center gap-2">
                        <p class="text-2xl font-black {{ $reconciliation->difference == 0 ? 'text-green-600' : 'text-red-500' }}">
                            S/ {{ number_format($reconciliation->difference, 2) }}
                        </p>
                        @if($reconciliation->difference == 0)
                            <x-icon name="check-circle" class="w-6 h-6 text-green-500" />
                        @else
                            <x-icon name="exclamation-circle" class="w-6 h-6 text-red-500" />
                        @endif
                    </div>
                </div>
            </div>

            {{-- Transactions Table --}}
            <x-card :padding="false" class="!rounded-2xl border border-surface-100 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-surface-100 bg-surface-50/30">
                    <h3 class="text-xs font-black uppercase text-surface-400 tracking-tighter">
                        Transacciones Conciliadas
                        <span class="ml-2 px-2 py-0.5 rounded-full bg-surface-100 text-surface-500 font-black text-[10px]">{{ $summary['count'] }}</span>
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-surface-50 border-b border-surface-100 text-surface-500 text-[10px] uppercase tracking-widest font-bold">
                                <th class="px-6 py-4">Fecha</th>
                                <th class="px-6 py-4">Referencia</th>
                                <th class="px-6 py-4">Descripción del Banco</th>
                                <th class="px-6 py-4 text-right">Monto</th>
                                <th class="px-6 py-4 text-center">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-100">
                            @forelse($reconciliation->bankStatements as $statement)
                                <tr class="hover:bg-surface-50/50 transition-colors">
                                    <td class="px-6 py-4 text-sm font-bold text-surface-800 whitespace-nowrap">
                                        {{ $statement->date->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-[10px] font-mono text-surface-400">
                                        {{ $statement->reference ?? '---' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-surface-700">
                                        {{ $statement->description }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-black whitespace-nowrap {{ $statement->amount < 0 ? 'text-red-500' : 'text-green-600' }}">
                                        S/ {{ number_format($statement->amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($statement->is_reconciled)
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-[10px] font-black uppercase tracking-widest">
                                                <x-icon name="check-circle" class="w-3 h-3" /> Conciliado
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-black uppercase tracking-widest">
                                                <x-icon name="clock" class="w-3 h-3" /> Pendiente
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center gap-4">
                                            <div class="w-16 h-16 rounded-3xl bg-surface-50 flex items-center justify-center border border-surface-100">
                                                <x-icon name="document-magnifying-glass" class="w-8 h-8 text-surface-200" />
                                            </div>
                                            <p class="text-sm font-bold text-surface-500">No hay transacciones vinculadas a esta conciliación.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        {{-- ─── Right column: Info panel ─── --}}
        <div class="space-y-6">

            {{-- Account Info --}}
            <x-card>
                <div class="p-6">
                    <h3 class="text-xs font-black uppercase text-surface-400 tracking-widest mb-5 flex items-center gap-2">
                        <x-icon name="building-library" class="w-4 h-4 text-primary-500" />
                        Cuenta Bancaria
                    </h3>
                    <div class="flex items-center gap-4 p-4 bg-primary-50 rounded-2xl border border-primary-100 mb-4 relative overflow-hidden">
                        <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-4">
                            <x-icon name="building-library" class="w-24 h-24" />
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-primary-600 flex items-center justify-center text-white shrink-0">
                            <x-icon name="banknotes" class="w-6 h-6" />
                        </div>
                        <div>
                            <p class="text-base font-black text-primary-900">{{ $reconciliation->bankAccount->bank_name }}</p>
                            @if($reconciliation->bankAccount->account_number)
                                <p class="text-xs font-mono text-primary-600">{{ $reconciliation->bankAccount->account_number }}</p>
                            @endif
                            <p class="text-[10px] text-primary-500 uppercase font-bold mt-0.5">{{ $reconciliation->bankAccount->account_type ?? 'Cuenta Bancaria' }}</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-surface-50">
                            <span class="text-xs font-bold text-surface-400 uppercase tracking-wider">Período</span>
                            <span class="text-sm font-black text-surface-800">
                                {{ $reconciliation->start_date->format('d/m/Y') }} – {{ $reconciliation->end_date->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-surface-50">
                            <span class="text-xs font-bold text-surface-400 uppercase tracking-wider">Moneda</span>
                            <span class="text-sm font-black text-surface-800">{{ $reconciliation->bankAccount->currency ?? 'PEN' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-xs font-bold text-surface-400 uppercase tracking-wider">Transacciones</span>
                            <span class="text-sm font-black text-surface-800">{{ $summary['count'] }}</span>
                        </div>
                    </div>
                </div>
            </x-card>

            {{-- Status & Notes --}}
            <x-card>
                <div class="p-6">
                    <h3 class="text-xs font-black uppercase text-surface-400 tracking-widest mb-5">Estado</h3>
                    <div class="flex items-center gap-2 mb-5">
                        @if($reconciliation->difference == 0)
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-100 text-green-700 text-xs font-black uppercase tracking-widest">
                                <x-icon name="check-circle" class="w-4 h-4" /> Conciliado
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-100 text-amber-700 text-xs font-black uppercase tracking-widest">
                                <x-icon name="exclamation-triangle" class="w-4 h-4" /> Diferencia encontrada
                            </span>
                        @endif
                    </div>

                    @if($reconciliation->notes)
                        <div class="p-4 bg-surface-50 rounded-xl border border-surface-100 text-sm text-surface-600 italic leading-relaxed">
                            {{ $reconciliation->notes }}
                        </div>
                    @endif

                    <div class="mt-5 pt-4 border-t border-surface-100 space-y-2">
                        <div class="flex justify-between text-xs">
                            <span class="text-surface-400 font-bold uppercase tracking-wider">Creado</span>
                            <span class="text-surface-600 font-bold">{{ $reconciliation->created_at->format('d/m/Y h:i A') }}</span>
                        </div>
                    </div>
                </div>
            </x-card>

            {{-- Actions --}}
            <x-card>
                <div class="p-6">
                    <h3 class="text-xs font-black uppercase text-surface-400 tracking-widest mb-4">Acciones</h3>
                    <div class="space-y-3">
                        <a href="{{ route('finance.reconciliation.create', ['bank_account_id' => $reconciliation->bank_account_id]) }}"
                           class="flex items-center gap-3 w-full px-4 py-3 rounded-xl border border-surface-200 hover:border-primary-400 hover:bg-primary-50 transition-all group">
                            <x-icon name="plus" class="w-4 h-4 text-surface-400 group-hover:text-primary-600" />
                            <span class="text-sm font-bold text-surface-700 group-hover:text-primary-700">Nueva conciliación</span>
                        </a>
                        <form action="{{ route('finance.reconciliation.destroy', $reconciliation) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar esta conciliación de forma permanente?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="flex items-center gap-3 w-full px-4 py-3 rounded-xl border border-surface-200 hover:border-red-400 hover:bg-red-50 transition-all group text-left">
                                <x-icon name="trash" class="w-4 h-4 text-surface-400 group-hover:text-red-500" />
                                <span class="text-sm font-bold text-surface-700 group-hover:text-red-600">Eliminar conciliación</span>
                            </button>
                        </form>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
@endsection
