@extends('layouts.app')

@section('title', 'Gastos')

@section('page-header')
    <x-page-header title="Gastos" description="Registra y gestiona los gastos del negocio">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-expense')">Nuevo Gasto</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$search = $search ?? '';
$category = $category ?? '';
$period = $period ?? 'month';
$status = $status ?? '';
@endphp

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-widget title="Gastos del Día" :value="'S/ ' . number_format($counts['today'], 2)" icon="arrow-up" color="danger" />
        <x-widget title="Gastos de la Semana" :value="'S/ ' . number_format($counts['week'], 2)" icon="calendar" color="danger" />
        <x-widget title="Gastos del Mes" :value="'S/ ' . number_format($counts['month'], 2)" icon="chart" color="danger" />
        <x-widget title="Pendiente de Pago" :value="'S/ ' . number_format($counts['pending'], 2)" icon="clock" color="warning" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar gastos..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm">
                </div>
                <select name="category" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Todas las categorías</option>
                    <option value="servicios" {{ $category === 'servicios' ? 'selected' : '' }}>Servicios</option>
                    <option value="sueldos" {{ $category === 'sueldos' ? 'selected' : '' }}>Sueldos</option>
                    <option value="alquiler" {{ $category === 'alquiler' ? 'selected' : '' }}>Alquiler</option>
                    <option value="insumos" {{ $category === 'insumos' ? 'selected' : '' }}>Insumos</option>
                    <option value="otro" {{ $category === 'otro' ? 'selected' : '' }}>Otro</option>
                </select>
                <select name="period" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Este mes</option>
                    <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hoy</option>
                    <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Esta semana</option>
                </select>
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                @if($search || $category || $period !== 'month')
                    <a href="{{ route('finance.expenses.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm">Limpiar</a>
                @endif
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'Fecha'],
            ['label' => 'Categoría'],
            ['label' => 'Descripción'],
            ['label' => 'Proveedor'],
            ['label' => 'Estado'],
            ['label' => 'Monto', 'class' => 'text-right']
        ]">
            @forelse($invoices as $invoice)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5 text-surface-600">{{ $invoice->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5"><x-badge :text="ucfirst($invoice->category ?? 'Otro')" color="blue" /></td>
                    <td class="px-4 py-3.5 text-surface-800">{{ $invoice->description ?? '-' }}</td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $invoice->supplier?->name ?? '-' }}</td>
                    <td class="px-4 py-3.5"><x-badge :text="$invoice->status === 'completed' ? 'Pagado' : 'Pendiente'" :color="$invoice->status === 'completed' ? 'success' : 'warning'" /></td>
                    <td class="px-4 py-3.5 text-right font-semibold text-red-600">S/ {{ number_format($invoice->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-surface-400">No hay gastos registrados.</td>
                </tr>
            @endforelse
        </x-table>

        @if($invoices instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <x-pagination :paginator="$invoices" />
        @endif
    </x-card>

    <x-modal id="expense" title="Nuevo Gasto" size="md">
        <form action="{{ route('finance.expenses.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Proveedor</label>
                    <select name="supplier_id" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                        <option value="">Seleccionar proveedor</option>
                        @foreach(\App\Models\Supplier::all() as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Categoría</label>
                    <select name="category" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                        <option value="">Seleccionar categoría</option>
                        <option value="servicios">Servicios</option>
                        <option value="sueldos">Sueldos</option>
                        <option value="alquiler">Alquiler</option>
                        <option value="insumos">Insumos</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                <x-input name="total" label="Monto" type="number" step="0.01" min="0.01" placeholder="0.00" required />
                <x-input name="description" label="Descripción" placeholder="Descripción del gasto" />
            </div>
            <x-slot:footer>
                <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-expense')">Cancelar</x-btn>
                <x-btn variant="danger" size="sm" type="submit">Registrar</x-btn>
            </x-slot:footer>
        </form>
    </x-modal>
@endsection
