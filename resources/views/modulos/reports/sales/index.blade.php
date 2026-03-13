@extends('layouts.app')
@section('title', 'Reportes')
@section('page-header')
    <x-page-header title="Reportes" description="Analiza el rendimiento de tu negocio">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="download">Exportar PDF</x-btn>
            <x-btn variant="outline" size="sm" icon="document-duplicate">Exportar Excel</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Ventas" value="S/ 125,450.00" icon="chart-bar" color="primary" href="#" />
        <x-widget title="Total Compras" value="S/ 45,230.00" icon="shopping-cart" color="info" href="#" />
        <x-widget title="Ganancia Bruta" value="S/ 80,220.00" icon="arrow-trending-up" color="success" href="#" />
        <x-widget title="Productos Vendidos" value="1,245" icon="cube" color="warning" href="#" />
    </div>

    <x-card title="Filtros" subtitle="Selecciona el rango de fechas y parámetros">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha Inicio</label>
                <input type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha Fin</label>
                <input type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Cliente</label>
                <select class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    <option value="">Todos los clientes</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Producto</label>
                <select class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    <option value="">Todos los productos</option>
                </select>
            </div>
            <div class="flex items-end">
                <x-btn variant="primary" class="w-full">Generar Reporte</x-btn>
            </div>
        </div>
    </x-card>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        <x-card title="Ventas por Día" subtitle="Últimos 7 días" class="lg:col-span-2">
            <div class="h-64 flex items-center justify-center bg-gradient-to-br from-surface-50 to-surface-100 rounded-lg border-2 border-dashed border-surface-200">
                <div class="text-center">
                    <svg class="w-12 h-12 text-surface-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 13h2v8H3v-8zm6-4h2v12H9V9zm6-4h2v16h-2V5zm6 8h2v8h-2v-8z" />
                    </svg>
                    <p class="text-sm text-surface-400 font-medium">Gráfico de Ventas por Día</p>
                    <p class="text-xs text-surface-300 mt-1">Se integrará con Chart.js</p>
                </div>
            </div>
        </x-card>

        <x-card title="Top Clientes" subtitle="Por monto total">
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 rounded-lg bg-surface-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center text-xs font-semibold">1</div>
                        <span class="text-sm text-surface-700">Comercial Andina S.A.C.</span>
                    </div>
                    <span class="text-sm font-semibold text-surface-800">S/ 15,420</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-lg bg-surface-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xs font-semibold">2</div>
                        <span class="text-sm text-surface-700">Constructora Norte S.A.C.</span>
                    </div>
                    <span class="text-sm font-semibold text-surface-800">S/ 12,890</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-lg bg-surface-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-xs font-semibold">3</div>
                        <span class="text-sm text-surface-700">Distribuidora Lima E.I.R.L.</span>
                    </div>
                    <span class="text-sm font-semibold text-surface-800">S/ 8,560</span>
                </div>
            </div>
        </x-card>
    </div>

    <x-card :padding="false" class="mt-6">
        <div class="p-4 border-b border-surface-100">
            <h3 class="text-lg font-semibold text-surface-800">Resumen de Ventas</h3>
        </div>
        <x-table :headers="[
            ['label' => 'Fecha'],
            ['label' => 'Facturas'],
            ['label' => 'Boletas'],
            ['label' => 'Notas Crédito'],
            ['label' => 'Total', 'class' => 'text-right']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5 text-surface-800">S/ 4,520.00</td>
                <td class="px-4 py-3.5 text-surface-800">S/ 1,250.00</td>
                <td class="px-4 py-3.5 text-surface-400">-</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 5,770.00</td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">09/03/2026</td>
                <td class="px-4 py-3.5 text-surface-800">S/ 8,200.00</td>
                <td class="px-4 py-3.5 text-surface-800">S/ 890.00</td>
                <td class="px-4 py-3.5 text-red-500">-S/ 450.00</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 8,640.00</td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">08/03/2026</td>
                <td class="px-4 py-3.5 text-surface-800">S/ 3,450.00</td>
                <td class="px-4 py-3.5 text-surface-800">S/ 1,680.00</td>
                <td class="px-4 py-3.5 text-surface-400">-</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 5,130.00</td>
            </tr>
        </x-table>
    </x-card>
@endsection
