@extends('layouts.app')

@section('title', 'Reportes de Finanzas')

@section('page-header')
    <x-page-header title="Reportes de Finanzas" description="Resumen financiero del negocio">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="download">Exportar PDF</x-btn>
            <x-btn variant="outline" size="sm" icon="table">Exportar Excel</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Ingresos Totales" value="S/ 125,450.00" icon="arrow-down" color="success" />
        <x-stat-card label="Gastos Totales" value="S/ 45,230.00" icon="arrow-up" color="danger" />
        <x-stat-card label="Ganancia Neta" value="S/ 80,220.00" icon="chart" color="primary" />
        <x-stat-card label="Margen de Ganancia" value="64%" icon="percent" color="success" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <x-card title="Flujo de Caja" subtitle="Ultimos 6 meses">
            <div class="space-y-4">
                @foreach([
                    ['month' => 'Marzo 2026', 'ingresos' => 45000, 'gastos' => 15000, 'color' => 'green'],
                    ['month' => 'Febrero 2026', 'ingresos' => 38000, 'gastos' => 12000, 'color' => 'blue'],
                    ['month' => 'Enero 2026', 'ingresos' => 42000, 'gastos' => 18000, 'color' => 'purple'],
                ] as $month)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-surface-600">{{ $month['month'] }}</span>
                            <span class="font-medium text-{{ $month['color'] }}-600">S/ {{ number_format($month['ingresos'] - $month['gastos']) }}</span>
                        </div>
                        <div class="w-full bg-surface-100 rounded-full h-2 flex">
                            <div class="bg-green-500 h-2 rounded-l" style="width: {{ ($month['ingresos'] / 50000) * 100 }}%"></div>
                            <div class="bg-red-400 h-2 rounded-r" style="width: {{ ($month['gastos'] / 50000) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-surface-100 flex justify-between text-sm">
                <span class="text-surface-500">Ingresos</span>
                <span class="font-medium text-green-600">S/ 125,000</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-surface-500">Gastos</span>
                <span class="font-medium text-red-600">S/ 45,000</span>
            </div>
        </x-card>

        <x-card title="Gastos por Categoria">
            <div class="space-y-3">
                @foreach([
                    ['name' => 'Mercaderia', 'amount' => 18000, 'percent' => 40],
                    ['name' => 'Sueldos', 'amount' => 12000, 'percent' => 27],
                    ['name' => 'Servicios', 'amount' => 5500, 'percent' => 12],
                    ['name' => 'Alquiler', 'amount' => 5000, 'percent' => 11],
                    ['name' => 'Otros', 'amount' => 4730, 'percent' => 10],
                ] as $cat)
                    <div class="flex items-center justify-between">
                        <span class="text-surface-700 text-sm">{{ $cat['name'] }}</span>
                        <div class="flex items-center gap-2">
                            <span class="text-surface-500 text-xs">S/ {{ number_format($cat['amount']) }}</span>
                            <div class="w-16 bg-surface-100 rounded-full h-1.5">
                                <div class="bg-primary-500 h-1.5 rounded-full" style="width: {{ $cat['percent'] }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>

        <x-card title="Balance General">
            <div class="space-y-4">
                <div>
                    <h4 class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-2">ACTIVOS</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-surface-600">Caja y Bancos</span>
                            <span class="font-medium text-surface-800">S/ 60,840</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-surface-600">Cuentas por Cobrar</span>
                            <span class="font-medium text-surface-800">S/ 12,500</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-surface-600">Inventario</span>
                            <span class="font-medium text-surface-800">S/ 185,450</span>
                        </div>
                        <div class="border-t border-surface-100 pt-2 flex justify-between text-sm font-semibold">
                            <span class="text-surface-800">Total Activos</span>
                            <span class="text-surface-800">S/ 258,790</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-2">PASIVOS</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-surface-600">Cuentas por Pagar</span>
                            <span class="font-medium text-surface-800">S/ 8,500</span>
                        </div>
                        <div class="border-t border-surface-100 pt-2 flex justify-between text-sm font-semibold">
                            <span class="text-surface-800">Total Pasivos</span>
                            <span class="text-surface-800">S/ 8,500</span>
                        </div>
                    </div>
                </div>
                <div class="bg-green-50 p-3 rounded-lg">
                    <div class="flex justify-between font-bold">
                        <span class="text-green-800">PATRIMONIO</span>
                        <span class="text-green-700">S/ 250,290</span>
                    </div>
                </div>
            </div>
        </x-card>
    </div>

    <x-card title="Detalle de Movimientos">
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2">
                <x-input type="search" placeholder="Buscar movimiento..." class="w-64" />
            </div>
            <div class="flex items-center gap-2">
                <x-select name="type" class="w-36">
                    <option value="">Todos los tipos</option>
                    <option value="ingreso">Ingreso</option>
                    <option value="gasto">Gasto</option>
                </x-select>
                <x-select name="period" class="w-36">
                    <option value="">Este mes</option>
                    <option value="today">Hoy</option>
                    <option value="week">Esta semana</option>
                    <option value="month">Este mes</option>
                </x-select>
            </div>
        </div>

        <div class="overflow-x-auto -mx-5">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-surface-100">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Fecha</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Tipo</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Categoria</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Descripcion</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Monto</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-50">
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 text-surface-600">10/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Ingreso" color="success" /></td>
                        <td class="px-5 py-3.5">Venta</td>
                        <td class="px-5 py-3.5">Factura F001-0001245</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-green-600">+ S/ 1,250.00</td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 text-surface-600">10/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Gasto" color="danger" /></td>
                        <td class="px-5 py-3.5">Servicios</td>
                        <td class="px-5 py-3.5">Pago de luz</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-red-600">- S/ 250.00</td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 text-surface-600">09/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Ingreso" color="success" /></td>
                        <td class="px-5 py-3.5">Cobro</td>
                        <td class="px-5 py-3.5">Cobro pendiente</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-green-600">+ S/ 3,200.00</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
