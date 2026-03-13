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

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Pendientes" value="8" icon="clock" color="warning" />
        <x-stat-card label="Aprobadas" value="12" icon="check" color="success" />
        <x-stat-card label="Recibidas" value="25" icon="package" color="primary" />
        <x-stat-card label="Total Mes" value="S/ 28,450" icon="currency" color="primary" />
    </div>

    <x-card>
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2">
                <x-input type="search" placeholder="Buscar órdenes..." class="w-64" />
            </div>
            <div class="flex items-center gap-2">
                <x-select name="status" class="w-36">
                    <option value="">Todos los estados</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="aprobada">Aprobada</option>
                    <option value="recibida">Recibida</option>
                    <option value="cancelada">Cancelada</option>
                </x-select>
            </div>
        </div>

        <div class="overflow-x-auto -mx-5">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-surface-100">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Orden</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Proveedor</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Fecha</th>
                        <th class="text-center px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Items</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Total</th>
                        <th class="text-center px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Estado</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-50">
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="font-medium text-surface-800">OC-2026-0156</div>
                            <div class="text-xs text-surface-400">Ferretería Industrial S.A.C.</div>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">Ferretería Industrial S.A.C.</td>
                        <td class="px-5 py-3.5 text-surface-600">10/03/2026</td>
                        <td class="px-5 py-3.5 text-center">5</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-surface-800">S/ 4,250.00</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Pendiente" color="warning" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-green-500 hover:text-green-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="font-medium text-surface-800">OC-2026-0155</div>
                            <div class="text-xs text-surface-400">Distribuidora Lima E.I.R.L.</div>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">Distribuidora Lima E.I.R.L.</td>
                        <td class="px-5 py-3.5 text-surface-600">09/03/2026</td>
                        <td class="px-5 py-3.5 text-center">3</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-surface-800">S/ 1,850.00</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Aprobada" color="success" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-primary-500 hover:text-primary-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="font-medium text-surface-800">OC-2026-0154</div>
                            <div class="text-xs text-surface-400">Tech Solutions Peru</div>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">Tech Solutions Peru</td>
                        <td class="px-5 py-3.5 text-surface-600">08/03/2026</td>
                        <td class="px-5 py-3.5 text-center">2</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-surface-800">S/ 8,500.00</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Recibida" color="primary" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="font-medium text-surface-800">OC-2026-0153</div>
                            <div class="text-xs text-surface-400">Pinturas del Norte</div>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">Pinturas del Norte</td>
                        <td class="px-5 py-3.5 text-surface-600">07/03/2026</td>
                        <td class="px-5 py-3.5 text-center">8</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-surface-800">S/ 3,200.00</td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Recibida" color="primary" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex items-center justify-between">
            <p class="text-sm text-surface-500">Mostrando 1-4 de 45 órdenes</p>
            <div class="flex items-center gap-2">
                <x-btn variant="outline" size="sm">Anterior</x-btn>
                <x-btn variant="outline" size="sm">1</x-btn>
                <x-btn variant="outline" size="sm">2</x-btn>
                <x-btn variant="outline" size="sm">3</x-btn>
                <x-btn variant="outline" size="sm">...</x-btn>
                <x-btn variant="outline" size="sm">12</x-btn>
                <x-btn variant="outline" size="sm">Siguiente</x-btn>
            </div>
        </div>
    </x-card>
@endsection
