@extends('layouts.app')

@section('title', 'Gastos')

@section('page-header')
    <x-page-header title="Gastos" description="Registra y gestiona los gastos del negocio">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus">Nuevo Gasto</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Gastos del Día" value="S/ 450.00" icon="arrow-up" color="danger" />
        <x-stat-card label="Gastos de la Semana" value="S/ 3,250.00" icon="calendar" color="danger" />
        <x-stat-card label="Gastos del Mes" value="S/ 12,890.00" icon="chart" color="danger" />
        <x-stat-card label="Pendiente de Pago" value="S/ 2,100.00" icon="clock" color="warning" />
    </div>

    <x-card>
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2">
                <x-input type="search" placeholder="Buscar gastos..." class="w-64" />
            </div>
            <div class="flex items-center gap-2">
                <x-select name="category" class="w-36">
                    <option value="">Todas las categorías</option>
                    <option value="servicios">Servicios</option>
                    <option value="sueldos">Sueldos</option>
                    <option value="alquiler">Alquiler</option>
                    <option value="insumos">Insumos</option>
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
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Categoría</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Descripción</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Proveedor</th>
                        <th class="text-center px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Estado</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Monto</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-50">
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 text-surface-600">10/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Servicios" color="blue" /></td>
                        <td class="px-5 py-3.5">Pago de luz eléctrica</td>
                        <td class="px-5 py-3.5">Luz del Sur</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Pagado" color="success" /></td>
                        <td class="px-5 py-3.5 text-right font-semibold text-red-600">S/ 250.00</td>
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
                        <td class="px-5 py-3.5"><x-badge text="Insumos" color="purple" /></td>
                        <td class="px-5 py-3.5">Compra de útiles de oficina</td>
                        <td class="px-5 py-3.5"> Librería Central</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Pagado" color="success" /></td>
                        <td class="px-5 py-3.5 text-right font-semibold text-red-600">S/ 150.00</td>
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
                        <td class="px-5 py-3.5"><x-badge text="Alquiler" color="amber" /></td>
                        <td class="px-5 py-3.5">Alquiler de local - Marzo</td>
                        <td class="px-5 py-3.5">Inmobiliaria Lima</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Pagado" color="success" /></td>
                        <td class="px-5 py-3.5 text-right font-semibold text-red-600">S/ 2,500.00</td>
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
                        <td class="px-5 py-3.5 text-surface-600">07/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Servicios" color="blue" /></td>
                        <td class="px-5 py-3.5">Pago de internet</td>
                        <td class="px-5 py-3.5">Telefónica</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Pendiente" color="warning" /></td>
                        <td class="px-5 py-3.5 text-right font-semibold text-surface-800">S/ 200.00</td>
                        <td class="px-5 py-3.5 text-right">
                            <button class="p-1.5 rounded-lg hover:bg-surface-100 text-green-500 hover:text-green-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 text-surface-600">05/03/2026</td>
                        <td class="px-5 py-3.5"><x-badge text="Sueldos" color="green" /></td>
                        <td class="px-5 py-3.5">Pago de planilla</td>
                        <td class="px-5 py-3.5">-</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Pagado" color="success" /></td>
                        <td class="px-5 py-3.5 text-right font-semibold text-red-600">S/ 8,000.00</td>
                        <td class="px-5 py-3.5 text-right">
                            <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
