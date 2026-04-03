@extends('layouts.app')
@section('title', 'Conciliación Bancaria')
@section('page-header')
    <x-page-header title="Conciliación Bancaria" description="Concilia tus cuentas bancarias">
    </x-page-header>
@endsection
@section('content')
    <div class="flex flex-col md:flex-row gap-4 mb-8">
        <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-widget title="Total Conciliaciones" :value="$counts['total']" icon="document-check" color="primary" />
            <x-widget title="Conciliaciones este mes" :value="$counts['this_month']" icon="calendar" color="success" />
        </div>
        <div class="flex items-center">
            <x-btn variant="primary" size="lg" href="{{ route('finance.reconciliation.create') }}" icon="plus" class="w-full md:w-auto shadow-lg shadow-primary-500/20 px-8">Nueva Conciliación</x-btn>
        </div>
    </div>

    <x-card :padding="false" title="Historial de Conciliaciones" class="!rounded-2xl border border-surface-100 shadow-sm overflow-hidden mb-12">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-surface-50 border-b border-surface-100 text-surface-500 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-6 py-4">Banco / Periodo</th>
                        <th class="px-6 py-4 text-right">Saldo Inicial</th>
                        <th class="px-6 py-4 text-right">Saldo Final</th>
                        <th class="px-6 py-4 text-right">Saldo Bancario</th>
                        <th class="px-6 py-4 text-right">Diferencia</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-100">
                    @forelse($reconciliations as $rec)
                        <tr class="hover:bg-surface-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-black text-surface-800">{{ $rec->bankAccount->bank_name }}</div>
                                <div class="text-[10px] text-surface-400 font-bold mt-1 uppercase tracking-tighter">
                                    {{ $rec->start_date->format('d M') }} - {{ $rec->end_date->format('d M, Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-surface-600">
                                {{ number_format($rec->initial_balance, 2) }}
                            </td>
                            <td class="px-6 py-4 text-right font-black text-surface-800">
                                {{ number_format($rec->final_balance, 2) }}
                            </td>
                            <td class="px-6 py-4 text-right font-black text-primary-600">
                                {{ number_format($rec->bank_balance, 2) }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-black {{ $rec->difference == 0 ? 'text-green-500' : 'text-red-500' }}">
                                    {{ number_format($rec->difference, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-[10px] font-black uppercase tracking-widest">
                                    <x-icon name="check-circle" class="w-3 h-3" /> {{ $rec->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('finance.reconciliation.show', $rec) }}"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-xl border border-surface-200 text-surface-500 hover:border-primary-400 hover:text-primary-600 hover:bg-primary-50 transition-all">
                                        <x-icon name="eye" class="w-4 h-4" />
                                    </a>
                                    <form action="{{ route('finance.reconciliation.destroy', $rec) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar esta conciliación?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-xl border border-surface-200 text-surface-500 hover:border-red-400 hover:text-red-500 hover:bg-red-50 transition-all">
                                            <x-icon name="trash" class="w-4 h-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <div class="w-16 h-16 rounded-3xl bg-surface-50 flex items-center justify-center rotate-3 border border-surface-100">
                                        <x-icon name="document-check" class="w-8 h-8 text-surface-200" />
                                    </div>
                                    <h4 class="text-lg font-black text-surface-800">No hay conciliaciones guardadas</h4>
                                    <p class="text-sm text-surface-400 max-w-xs">Comienza una nueva conciliación para sincronizar tus saldos bancarios.</p>
                                    <x-btn variant="primary" size="md" href="{{ route('finance.reconciliation.create') }}" icon="plus" class="mt-2">Iniciar Conciliación</x-btn>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reconciliations->hasPages())
            <div class="px-6 py-4 border-t border-surface-100 bg-surface-50/50">
                {{ $reconciliations->links() }}
            </div>
        @endif
    </x-card>
@endsection
