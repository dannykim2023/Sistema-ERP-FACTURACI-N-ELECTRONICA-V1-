@extends('layouts.app')
@section('title', 'Cotizaciones')
@section('page-header')
    <x-page-header title="Cotizaciones" description="Gestiona cotizaciones para tus clientes">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.quotes.create') }}">Nueva
                Cotización</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" placeholder="Buscar cotización..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <select class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Todos los estados</option>
                    <option>Enviada</option>
                    <option>Aceptada</option>
                    <option>Rechazada</option>
                    <option>Vencida</option>
                </select>
            </div>
        </div>
        <x-table :headers="[
            ['label' => 'Número'],
            ['label' => 'Cliente'],
            ['label' => 'Fecha'],
            ['label' => 'Vencimiento'],
            ['label' => 'Total', 'class' => 'text-right'],
            ['label' => 'Estado'],
            ['label' => '', 'class' => 'w-28'],
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">COT-000045</td>
                <td class="px-4 py-3.5 text-surface-600">Comercial Andina S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5 text-surface-600">25/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 4,500.00</td>
                <td class="px-4 py-3.5"><x-badge text="Enviada" color="info" /></td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"
                            title="Ver"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"
                            title="Editar"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-green-500"
                            title="Convertir a Factura"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"
                            title="Eliminar"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg></button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">COT-000044</td>
                <td class="px-4 py-3.5 text-surface-600">Constructora Norte S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">08/03/2026</td>
                <td class="px-4 py-3.5 text-surface-600">23/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 12,800.00</td>
                <td class="px-4 py-3.5"><x-badge text="Aceptada" color="success" /></td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"
                            title="Ver"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"
                            title="Editar"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-green-500"
                            title="Convertir a Factura"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"
                            title="Eliminar"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg></button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">COT-000043</td>
                <td class="px-4 py-3.5 text-surface-600">Distribuidora Lima E.I.R.L.</td>
                <td class="px-4 py-3.5 text-surface-600">05/03/2026</td>
                <td class="px-4 py-3.5 text-surface-600">20/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 2,150.00</td>
                <td class="px-4 py-3.5"><x-badge text="Rechazada" color="danger" /></td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"
                            title="Ver"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"
                            title="Editar"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-green-500"
                            title="Convertir a Factura"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"
                            title="Eliminar"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg></button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">COT-000042</td>
                <td class="px-4 py-3.5 text-surface-600">Tech Solutions S.A.</td>
                <td class="px-4 py-3.5 text-surface-600">01/03/2026</td>
                <td class="px-4 py-3.5 text-surface-600">16/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 8,900.00</td>
                <td class="px-4 py-3.5"><x-badge text="Vencida" color="default" /></td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"
                            title="Ver"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"
                            title="Editar"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-green-500"
                            title="Convertir a Factura"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"
                            title="Eliminar"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg></button>
                    </div>
                </td>
            </tr>
        </x-table>
        <div class="flex items-center justify-between px-4 py-3 border-t border-surface-100">
            <p class="text-sm text-surface-400">Mostrando <span class="font-medium text-surface-600">1</span> a <span
                    class="font-medium text-surface-600">4</span> de <span class="font-medium text-surface-600">45</span>
            </p>
            <div class="flex items-center gap-1">
                <button class="px-3 py-1.5 rounded-lg text-sm text-surface-400 cursor-not-allowed">Anterior</button>
                <button class="px-3 py-1.5 rounded-lg text-sm bg-primary-500 text-white font-medium">1</button>
                <button class="px-3 py-1.5 rounded-lg text-sm text-surface-600 hover:bg-surface-100">2</button>
                <button class="px-3 py-1.5 rounded-lg text-sm text-surface-600 hover:bg-surface-100">Siguiente</button>
            </div>
        </div>
    </x-card>
@endsection
