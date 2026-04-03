@extends('layouts.app')

@section('title', 'Inicio')

@section('page-header')
    <x-page-header title="Inicio" description="Resumen general de tu negocio">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.invoices.create') }}">Nueva Venta</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-widget title="Ventas del Mes" :value="'S/ ' . number_format($salesMonth, 2)" icon="chart-bar" color="primary" href="#" />
        <x-widget title="Facturas Pendientes" :value="$pendingInvoices" icon="document-text" color="warning" href="#" />
        <x-widget title="Ingresos del Día" :value="'S/ ' . number_format($incomeToday, 2)" icon="arrow-trending-up" color="success" href="#" />
        <x-widget title="Gastos del Día" :value="'S/ ' . number_format(abs($expensesToday), 2)" icon="arrow-trending-down" color="danger" href="#" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-widget title="Saldo en Caja" :value="'S/ ' . number_format($cashBalance, 2)" icon="banknotes" color="success" href="#" />
        <x-widget title="Saldo en Bancos" :value="'S/ ' . number_format($bankBalance, 2)" icon="building-library" color="info" href="#" />
        <x-widget title="Bajo Stock" :value="$lowStock" icon="cube" color="warning" href="{{ route('inventory.products.index') }}" />
        <x-widget title="Total Clientes" :value="$totalClients" icon="users" color="neutral" href="{{ route('contacts.index') }}" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2">
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-surface-800">Actividad Reciente</h3>
                        <a href="{{ route('sales.invoices.index') }}" class="text-sm text-primary-500 hover:text-primary-600 font-medium">Ver todos →</a>
                    </div>
                </div>
                <x-table :headers="[
                    ['label' => 'Tipo'],
                    ['label' => 'Referencia'],
                    ['label' => 'Cliente/Proveedor'],
                    ['label' => 'Monto', 'class' => 'text-right'],
                    ['label' => 'Fecha'],
                ]">
                    @forelse($recentActivity as $activity)
                        <tr class="hover:bg-surface-50/50 transition-colors">
                            <td class="px-4 py-3">
                                <x-badge :text="$activity['type']" color="{{ $activity['type_color'] }}" />
                            </td>
                            <td class="px-4 py-3 font-medium text-surface-800">{{ $activity['reference'] }}</td>
                            <td class="px-4 py-3 text-surface-600">{{ Str::limit($activity['contact'], 25) }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-surface-800">
                                S/ {{ number_format($activity['amount'], 2) }}
                            </td>
                            <td class="px-4 py-3 text-surface-500">{{ $activity['date'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-surface-400">No hay actividad reciente.</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Productos con Bajo Stock" subtitle="Requieren reposición">
                <div class="space-y-3">
                    @forelse($lowStockProducts as $product)
                        <a href="{{ route('inventory.products.index') }}"
                            class="flex items-center justify-between p-3 rounded-lg {{ $product->stock == 0 ? 'bg-red-50/50 border border-red-100' : 'bg-amber-50/50 border border-amber-100' }} hover:bg-red-50 transition-colors">
                            <div>
                                <p class="text-sm font-medium text-surface-800">{{ Str::limit($product->name, 20) }}</p>
                                <p class="text-xs text-surface-400">
                                    Mín: {{ $product->min_stock }} | Actual: 
                                    <span class="{{ $product->stock == 0 ? 'text-red-600 font-semibold' : 'text-amber-600 font-semibold' }}">
                                        {{ $product->stock }}
                                    </span>
                                </p>
                            </div>
                            <div class="w-10 h-10 rounded-full {{ $product->stock == 0 ? 'bg-red-100' : 'bg-amber-100' }} flex items-center justify-center">
                                <span class="text-xs font-bold {{ $product->stock == 0 ? 'text-red-600' : 'text-amber-600' }}">
                                    {{ $product->stock }}
                                </span>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-surface-400 text-center py-4">No hay productos con bajo stock.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-card title="Ventas de la Semana" subtitle="Últimos 7 días">
            <div
                class="h-64 flex items-center justify-center bg-gradient-to-br from-surface-50 to-surface-100 rounded-lg border-2 border-dashed border-surface-200">
                <div class="text-center">
                    <svg class="w-12 h-12 text-surface-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 13h2v8H3v-8zm6-4h2v12H9V9zm6-4h2v16h-2V5zm6 8h2v8h-2v-8z" />
                    </svg>
                    <p class="text-sm text-surface-400 font-medium">Gráfico de Ventas</p>
                    <p class="text-xs text-surface-300 mt-1">Se integrará con Chart.js</p>
                </div>
            </div>
        </x-card>

        <x-card title="Ventas por Categoría" subtitle="Distribución del mes">
            <div
                class="h-64 flex items-center justify-center bg-gradient-to-br from-surface-50 to-surface-100 rounded-lg border-2 border-dashed border-surface-200">
                <div class="text-center">
                    <svg class="w-12 h-12 text-surface-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                    </svg>
                    <p class="text-sm text-surface-400 font-medium">Gráfico Circular</p>
                    <p class="text-xs text-surface-300 mt-1">Se integrará con Chart.js</p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
