@extends('layouts.app')
@section('title', 'Caja')
@section('page-header')
    <x-page-header title="Caja" description="Movimientos de caja">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-income')">Registrar Ingreso</x-btn>
            <x-btn variant="danger" size="sm" icon="minus" @click="$dispatch('open-modal-expense')">Registrar Egreso</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$search = $search ?? '';
$type = $type ?? '';
@endphp

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-widget title="Saldo Actual" :value="'S/ ' . number_format($counts['balance'], 2)" icon="banknotes" color="success" />
        <x-widget title="Ingresos del Mes" :value="'S/ ' . number_format($counts['month_income'], 2)" icon="arrow-trending-up" color="primary" />
        <x-widget title="Egresos del Mes" :value="'S/ ' . number_format($counts['month_expense'], 2)" icon="arrow-trending-down" color="danger" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar movimiento..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm">
                </div>
                <select name="type" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Todos los tipos</option>
                    <option value="income" {{ $type === 'income' ? 'selected' : '' }}>Ingreso</option>
                    <option value="expense" {{ $type === 'expense' ? 'selected' : '' }}>Egreso</option>
                </select>
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                @if($search || $type)
                    <a href="{{ route('finance.cash.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm">Limpiar</a>
                @endif
            </form>
        </div>
        <x-table :headers="[
            ['label' => 'Fecha'],
            ['label' => 'Tipo'],
            ['label' => 'Descripción'],
            ['label' => 'Referencia'],
            ['label' => 'Monto', 'class' => 'text-right']
        ]">
            @forelse($invoices as $invoice)
                <tr class="hover:bg-surface-50/50">
                    <td class="px-4 py-3.5 text-surface-600">{{ $invoice->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5">
                        @if($invoice->type === 'sale')
                            <x-badge text="Ingreso" color="success" />
                        @else
                            <x-badge text="Egreso" color="danger" />
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-surface-800">{{ $invoice->description ?? '-' }}</td>
                    <td class="px-4 py-3.5 text-surface-500">{{ $invoice->reference ?? '-' }}</td>
                    <td class="px-4 py-3.5 text-right font-semibold {{ $invoice->type === 'sale' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $invoice->type === 'sale' ? '+' : '-' }}S/ {{ number_format($invoice->total, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-surface-400">No hay movimientos registrados.</td>
                </tr>
            @endforelse
        </x-table>

        @if($invoices instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <x-pagination :paginator="$invoices" />
        @endif
    </x-card>

    <x-modal id="income" title="Registrar Ingreso" size="md">
        <form action="{{ route('finance.cash.store') }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="income">
            <div class="space-y-4">
                <x-input name="description" label="Descripción" placeholder="Ej: Venta al contado" required />
                <x-input name="amount" label="Monto" type="number" step="0.01" min="0.01" placeholder="0.00" required />
                <x-input name="reference" label="Referencia" placeholder="N° de comprobante" />
            </div>
            <x-slot:footer>
                <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-income')">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" type="submit">Registrar</x-btn>
            </x-slot:footer>
        </form>
    </x-modal>

    <x-modal id="expense" title="Registrar Egreso" size="md">
        <form action="{{ route('finance.cash.store') }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="expense">
            <div class="space-y-4">
                <x-input name="description" label="Descripción" placeholder="Ej: Pago de servicio" required />
                <x-input name="amount" label="Monto" type="number" step="0.01" min="0.01" placeholder="0.00" required />
                <x-input name="reference" label="Referencia" placeholder="N° de comprobante" />
            </div>
            <x-slot:footer>
                <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-expense')">Cancelar</x-btn>
                <x-btn variant="danger" size="sm" type="submit">Registrar</x-btn>
            </x-slot:footer>
        </form>
    </x-modal>
@endsection
