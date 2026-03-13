@extends('layouts.app')

@section('title', 'Inicio')

@section('page-header')
    <x-page-header title="Inicio" description="Resumen general de tu negocio">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus">Nueva Venta</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    {{-- Widgets --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-widget title="Ventas del Mes" value="S/ 48,320.00" icon="chart-bar" color="primary" trend="up"
            trendValue="+12.5%" href="#" />
        <x-widget title="Facturas Pendientes" value="12" icon="document-text" color="warning" href="#" />
        <x-widget title="Ingresos del Día" value="S/ 3,450.00" icon="arrow-trending-up" color="success" trend="up"
            trendValue="+8.2%" href="#" />
        <x-widget title="Gastos del Día" value="S/ 890.00" icon="arrow-trending-down" color="danger" trend="down"
            trendValue="-3.1%" href="#" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-widget title="Saldo en Caja" value="S/ 5,230.00" icon="banknotes" color="success" href="#" />
        <x-widget title="Saldo en Bancos" value="S/ 42,150.00" icon="building-library" color="info" href="#" />
        <x-widget title="Bajo Stock" value="7" icon="cube" color="warning" href="#" />
        <x-widget title="Total Clientes" value="245" icon="users" color="neutral" href="#" />
    </div>

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- Actividad Reciente --}}
        <div class="lg:col-span-2">
            <x-card :padding="false">
                <div class="p-4 border-b border-surface-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-surface-800">Actividad Reciente</h3>
                        <a href="#" class="text-sm text-primary-500 hover:text-primary-600 font-medium">Ver todos
                            →</a>
                    </div>
                </div>
                <x-table :headers="[
                    ['label' => 'Tipo'],
                    ['label' => 'Referencia'],
                    ['label' => 'Cliente/Proveedor'],
                    ['label' => 'Monto', 'class' => 'text-right'],
                    ['label' => 'Fecha'],
                    ['label' => '', 'class' => 'w-20'],
                ]">
                    <tr class="hover:bg-surface-50/50">
                        <td class="px-4 py-3"><x-badge text="Venta" color="success" /></td>
                        <td class="px-4 py-3 font-medium text-surface-800">F001-000124</td>
                        <td class="px-4 py-3 text-surface-600">Comercial Andina S.A.C.</td>
                        <td class="px-4 py-3 text-right font-semibold text-surface-800">S/ 1,250.00</td>
                        <td class="px-4 py-3 text-surface-500">10/03/2026</td>
                        <td class="px-4 py-3 text-right">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50">
                        <td class="px-4 py-3"><x-badge text="Venta" color="success" /></td>
                        <td class="px-4 py-3 font-medium text-surface-800">B001-000089</td>
                        <td class="px-4 py-3 text-surface-600">María García López</td>
                        <td class="px-4 py-3 text-right font-semibold text-surface-800">S/ 450.00</td>
                        <td class="px-4 py-3 text-surface-500">10/03/2026</td>
                        <td class="px-4 py-3 text-right">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50">
                        <td class="px-4 py-3"><x-badge text="Compra" color="info" /></td>
                        <td class="px-4 py-3 font-medium text-surface-800">OC-000045</td>
                        <td class="px-4 py-3 text-surface-600">Proveedores del Norte S.A.C.</td>
                        <td class="px-4 py-3 text-right font-semibold text-surface-800">S/ 2,800.00</td>
                        <td class="px-4 py-3 text-surface-500">09/03/2026</td>
                        <td class="px-4 py-3 text-right">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50">
                        <td class="px-4 py-3"><x-badge text="Nota Crédito" color="danger" /></td>
                        <td class="px-4 py-3 font-medium text-surface-800">NC001-000012</td>
                        <td class="px-4 py-3 text-surface-600">Tech Solutions S.A.</td>
                        <td class="px-4 py-3 text-right font-semibold text-red-600">S/ -850.00</td>
                        <td class="px-4 py-3 text-surface-500">09/03/2026</td>
                        <td class="px-4 py-3 text-right">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50">
                        <td class="px-4 py-3"><x-badge text="Ingreso" color="success" /></td>
                        <td class="px-4 py-3 font-medium text-surface-800">ING-000023</td>
                        <td class="px-4 py-3 text-surface-600">Pago Factura F001-000120</td>
                        <td class="px-4 py-3 text-right font-semibold text-surface-800">S/ 3,200.00</td>
                        <td class="px-4 py-3 text-surface-500">08/03/2026</td>
                        <td class="px-4 py-3 text-right">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                </x-table>
            </x-card>
        </div>

        {{-- Quick Actions & Alerts --}}
        <div class="space-y-6">
            {{-- Productos Bajo Stock --}}
            <x-card title="Productos con Bajo Stock" subtitle="Requieren reposición">
                <div class="space-y-3">
                    <a href="#"
                        class="flex items-center justify-between p-3 rounded-lg bg-red-50/50 border border-red-100 hover:bg-red-50 transition-colors">
                        <div>
                            <p class="text-sm font-medium text-surface-800">Cemento Sol 42.5kg</p>
                            <p class="text-xs text-surface-400">Mín: 50 | Actual: <span
                                    class="text-red-600 font-semibold">8</span></p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <span class="text-xs font-bold text-red-600">8</span>
                        </div>
                    </a>
                    <a href="#"
                        class="flex items-center justify-between p-3 rounded-lg bg-amber-50/50 border border-amber-100 hover:bg-amber-50 transition-colors">
                        <div>
                            <p class="text-sm font-medium text-surface-800">Pintura Latex Blanca 4L</p>
                            <p class="text-xs text-surface-400">Mín: 20 | Actual: <span
                                    class="text-amber-600 font-semibold">15</span></p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center">
                            <span class="text-xs font-bold text-amber-600">15</span>
                        </div>
                    </a>
                    <a href="#"
                        class="flex items-center justify-between p-3 rounded-lg bg-red-50/50 border border-red-100 hover:bg-red-50 transition-colors">
                        <div>
                            <p class="text-sm font-medium text-surface-800">Tubo PVC 1/2" x 5m</p>
                            <p class="text-xs text-surface-400">Mín: 30 | Actual: <span
                                    class="text-red-600 font-semibold">5</span></p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <span class="text-xs font-bold text-red-600">5</span>
                        </div>
                    </a>
                </div>
            </x-card>

            {{-- Accesos Rápidos --}}

        </div>
    </div>

    {{-- Charts Section Placeholder --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-card title="Ventas de la Semana" subtitle="Últimos 7 días">
            <div
                class="h-64 flex items-center justify-center bg-gradient-to-br from-surface-50 to-surface-100 rounded-lg border-2 border-dashed border-surface-200">
                <div class="text-center">
                    <svg class="w-12 h-12 text-surface-300 mx-auto mb-2" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 13h2v8H3v-8zm6-4h2v12H9V9zm6-4h2v16h-2V5zm6 8h2v8h-2v-8z" />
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
                    <svg class="w-12 h-12 text-surface-300 mx-auto mb-2" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                    </svg>
                    <p class="text-sm text-surface-400 font-medium">Gráfico Circular</p>
                    <p class="text-xs text-surface-300 mt-1">Se integrará con Chart.js</p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
