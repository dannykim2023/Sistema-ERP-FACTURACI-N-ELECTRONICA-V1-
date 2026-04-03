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
        <x-widget title="Total Ingresos (Rango)" value="S/ {{ number_format($totalGeneral, 2) }}" icon="chart-bar" color="primary" href="#" />
        <x-widget title="Total Facturado" value="S/ {{ number_format($totalSales, 2) }}" icon="document-text" color="info" href="#" />
        <x-widget title="Notas de Venta" value="S/ {{ number_format($totalSalesNotes, 2) }}" icon="clipboard-document" color="success" href="#" />
        <x-widget title="Docs Emitidos" value="{{ $totalDocs }}" icon="cube" color="warning" href="#" />
    </div>

    <x-card title="Filtros" subtitle="Selecciona el rango de fechas y parámetros">
        <form action="{{ route('reports.sales.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha Inicio</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha Fin</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Cliente</label>
                <select name="client_id" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    <option value="">Todos los clientes</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Producto</label>
                <select name="product_id" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    <option value="">Todos los productos</option>
                </select>
            </div>
            <div class="flex items-end">
                <x-btn type="submit" variant="primary" class="w-full">Generar Reporte</x-btn>
            </div>
        </form>
    </x-card>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        <x-card title="Ventas en el Periodo" subtitle="Desglose general" class="lg:col-span-2">
            <div class="h-64 flex items-center justify-center bg-gradient-to-br from-surface-50 to-surface-100 rounded-lg border-2 border-dashed border-surface-200">
                <div class="text-center">
                    <svg class="w-12 h-12 text-surface-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 13h2v8H3v-8zm6-4h2v12H9V9zm6-4h2v16h-2V5zm6 8h2v8h-2v-8z" />
                    </svg>
                    <p class="text-sm text-surface-400 font-medium">Gráfico de Ventas en Construcción</p>
                    <p class="text-xs text-surface-300 mt-1">Se integrará con Chart.js en la próxima fase</p>
                </div>
            </div>
        </x-card>

        <x-card title="Top Clientes Facturados" subtitle="Por monto total">
            <div class="space-y-3">
                @forelse($topClients as $index => $client)
                <div class="flex items-center justify-between p-3 rounded-lg bg-surface-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center text-xs font-semibold">{{ $index + 1 }}</div>
                        <span class="text-sm text-surface-700">{{ $client->name }}</span>
                    </div>
                    <span class="text-sm font-semibold text-surface-800">S/ {{ number_format($client->total, 2) }}</span>
                </div>
                @empty
                <div class="p-4 text-center text-sm text-surface-400">No hay datos en el periodo.</div>
                @endforelse
            </div>
        </x-card>
    </div>

    <x-card :padding="false" class="mt-6">
        <div class="p-4 border-b border-surface-100">
            <h3 class="text-lg font-semibold text-surface-800">Resumen Diario de Facturación</h3>
        </div>
        <x-table :headers="[
            ['label' => 'Fecha'],
            ['label' => 'Docs Emitidos'],
            ['label' => 'Total Facturado', 'class' => 'text-right']
        ]">
            @forelse($dailySummary as $day)
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">{{ \Carbon\Carbon::parse($day->issue_date)->format('d/m/Y') }}</td>
                <td class="px-4 py-3.5 text-surface-800">{{ $day->count_facturas }} comprobantes</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ {{ number_format($day->total_facturas, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center p-8 text-surface-500">No hay movimientos registrados en estas fechas.</td>
            </tr>
            @endforelse
        </x-table>
    </x-card>
@endsection
