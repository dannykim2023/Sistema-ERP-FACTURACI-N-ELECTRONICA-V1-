@extends('layouts.app')

@section('title', 'Órdenes de Compra')

@section('page-header')
    <x-page-header title="Órdenes de Compra" description="Gestiona las órdenes de compra a proveedores">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="download">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus">Nueva Orden</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$search = $search ?? '';
$status = $status ?? '';
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
@endphp

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-widget title="Pendientes" value="{{ $counts['pendiente'] ?? 0 }}" icon="clock" color="warning" />
        <x-widget title="Aprobadas" value="{{ $counts['aprobada'] ?? 0 }}" icon="check" color="success" />
        <x-widget title="Recibidas" value="{{ $counts['recibida'] ?? 0 }}" icon="package" color="primary" />
        <x-widget title="Total Mes" value="S/ {{ number_format($counts['totalMonth'] ?? 0, 2) }}" icon="currency" color="primary" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <input type="text" name="search" placeholder="Buscar órdenes..." value="{{ $search }}" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <select name="status" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Estado: Todos</option>
                    <option value="pendiente" {{ $status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="aprobada" {{ $status == 'aprobada' ? 'selected' : '' }}>Aprobada</option>
                    <option value="recibida" {{ $status == 'recibida' ? 'selected' : '' }}>Recibida</option>
                    <option value="cancelada" {{ $status == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                </select>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                <a href="{{ route('purchases.orders.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm text-surface-600 hover:bg-surface-50">Limpiar</a>
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'Orden'],
            ['label' => 'Proveedor'],
            ['label' => 'Fecha'],
            ['label' => 'Items', 'class' => 'text-center'],
            ['label' => 'Total', 'class' => 'text-right'],
            ['label' => 'Estado', 'class' => 'text-center'],
            ['label' => 'Acciones', 'class' => 'w-28']
        ]">
            @forelse($orders as $order)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5">
                        <div class="font-medium text-surface-800">{{ $order->number }}</div>
                        <div class="text-xs text-surface-400">{{ $order->contact->name ?? 'N/A' }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $order->contact->name ?? '-' }}</td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $order->issue_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5 text-center text-surface-600">{{ $order->items->count() ?? 0 }}</td>
                    <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ {{ number_format($order->total_amount, 2) }}</td>
                    <td class="px-4 py-3.5 text-center">
                        @php
                            $colors = ['pendiente' => 'warning', 'aprobada' => 'success', 'recibida' => 'primary', 'cancelada' => 'danger'];
                        @endphp
                        <x-badge :text="ucfirst($order->status)" :color="$colors[$order->status] ?? 'default'" />
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500" title="Ver">
                                <x-icon name="eye" class="w-4 h-4" />
                            </button>
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500" title="Editar">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </button>
                            @if($order->status === 'aprobada')
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-green-500" title="Recibir">
                                <x-icon name="check" class="w-4 h-4" />
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-surface-400 text-sm">No se encontraron órdenes de compra.</td>
                </tr>
            @endforelse
        </x-table>

        @if($orders instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <x-pagination :paginator="$orders" />
        @endif
    </x-card>
@endsection
