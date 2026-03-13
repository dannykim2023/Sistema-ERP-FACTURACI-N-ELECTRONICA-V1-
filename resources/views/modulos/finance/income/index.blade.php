@extends('layouts.app')

@section('title', 'Ingresos')

@section('page-header')
    <x-page-header title="Ingresos" description="Registra y gestiona los ingresos del negocio">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus">Nuevo Ingreso</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Ingresos del Día" value="S/ 3,450.00" icon="arrow-down" color="success" />
        <x-stat-card label="Ingresos de la Semana" value="S/ 18,230.00" icon="calendar" color="primary" />
        <x-stat-card label="Ingresos del Mes" value="S/ 65,890.00" icon="chart" color="success" />
        <x-stat-card label="Pendiente de Cobro" value="S/ 8,500.00" icon="clock" color="warning" />
    </div>

    <x-card>
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2">
                <x-input type="search" placeholder="Buscar ingresos..." class="w-64" />
            </div>
            <div class="flex items-center gap-2">
                <x-select name="type" class="w-36">
                    <option value="">Todos los tipos</option>
                    <option value="venta">Venta</option>
                    <option value="cobro">Cobro</option>
                    <option value="otro">Otro</option>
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
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Descripción</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Cliente</th>
                        <th class="text-center px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Estado</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Monto</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-50">
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 text-surface-600">10/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Venta" color="primary" /></td>
                        <td class="px-5 py-3.5">Factura F001-0001245</td>
                        <td class="px-5 py-3.5">Comercial Andina S.A.C.</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Cobrado" color="success" /></td>
                        <td class="px-5 py-3.5 text-right font-semibold text-green-600">S/ 1,250.00</td>
                        <td class="px-5 py-3.5 text-right">
                            <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 text-surface-600">10/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Venta" color="primary" /></td>
                        <td class="px-5 py-3.5">Boleta B001-0000892</td>
                        <td class="px-5 py-3.5">María García López</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Cobrado" color="success" /></td>
                        <td class="px-5 py-3.5 text-right font-semibold text-green-600">S/ 180.00</td>
                        <td class="px-5 py-3.5 text-right">
                            <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 text-surface-600">09/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Cobro" color="success" /></td>
                        <td class="px-5 py-3.5">Cobro de factura pendiente</td>
                        <td class="px-5 py-3.5">Tech Solutions S.A.</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Cobrado" color="success" /></td>
                        <td class="px-5 py-3.5 text-right font-semibold text-green-600">S/ 3,200.00</td>
                        <td class="px-5 py-3.5 text-right">
                            <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 text-surface-600">08/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Venta" color="primary" /></td>
                        <td class="px-5 py-3.5">Factura F001-0001243</td>
                        <td class="px-5 py-3.5">Distribuidora Lima E.I.R.L.</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Pendiente" color="warning" /></td>
                        <td class="px-5 py-3.5 text-right font-semibold text-surface-800">S/ 8,500.00</td>
                        <td class="px-5 py-3.5 text-right">
                            <button class="p-1.5 rounded-lg hover:bg-surface-100 text-green-500 hover:text-green-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
