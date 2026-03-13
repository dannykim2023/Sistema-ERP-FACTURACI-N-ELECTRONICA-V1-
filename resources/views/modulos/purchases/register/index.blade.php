@extends('layouts.app')

@section('title', 'Registrar Compra')

@section('page-header')
    <x-page-header title="Registrar Compra" description="Registra una nueva compra a proveedor">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="x">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" icon="check">Registrar Compra</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Datos de la Compra">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input label="Proveedor" placeholder="Seleccionar proveedor" />
                    <x-input label="Número de Factura" placeholder="Ej: F001-000123" />
                    <x-input label="Fecha de Emisión" type="date" />
                    <x-input label="Fecha de Vencimiento" type="date" />
                    <x-select name="document_type" label="Tipo de Documento" class="md:col-span-2">
                        <option value="">Seleccionar tipo</option>
                        <option value="factura">Factura</option>
                        <option value="boleta">Boleta</option>
                        <option value="guia">Guía de Remisión</option>
                    </x-select>
                </div>
            </x-card>

            <x-card title="Agregar Productos">
                <div class="mb-4">
                    <x-input type="search" placeholder="Buscar productos por nombre o SKU..." />
                </div>

                <div class="overflow-x-auto -mx-5">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-surface-100">
                                <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Producto</th>
                                <th class="text-center px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Cantidad</th>
                                <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Precio Unit.</th>
                                <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Total</th>
                                <th class="text-center px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-50">
                            <tr class="hover:bg-surface-50/50 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-surface-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-surface-800">Cemento Sol 42.5kg</p>
                                            <p class="text-xs text-surface-400">SKU: CEM-SOL-425</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-input type="number" value="50" class="w-20 text-center" />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <x-input type="number" value="28.00" class="w-24 text-right" />
                                </td>
                                <td class="px-5 py-3.5 text-right font-semibold text-surface-800">S/ 1,400.00</td>
                                <td class="px-5 py-3.5 text-center">
                                    <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-50/50 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-surface-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-surface-800">Tubos PVC 1/2" x 5m</p>
                                            <p class="text-xs text-surface-400">SKU: TUB-PVC-012</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-input type="number" value="100" class="w-20 text-center" />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <x-input type="number" value="15.50" class="w-24 text-right" />
                                </td>
                                <td class="px-5 py-3.5 text-right font-semibold text-surface-800">S/ 1,550.00</td>
                                <td class="px-5 py-3.5 text-center">
                                    <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <x-btn variant="outline" size="sm" icon="plus">Agregar Producto</x-btn>
                </div>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Resumen">
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">Subtotal</span>
                        <span class="font-medium text-surface-800">S/ 2,950.00</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-surface-500">IGV (18%)</span>
                        <span class="font-medium text-surface-800">S/ 531.00</span>
                    </div>
                    <div class="border-t border-surface-100 pt-3 flex justify-between">
                        <span class="font-semibold text-surface-800">Total</span>
                        <span class="font-bold text-lg text-surface-800">S/ 3,481.00</span>
                    </div>
                </div>

                <div class="mt-4 space-y-3">
                    <x-select name="payment_method" label="Forma de Pago">
                        <option value="contado">Contado</option>
                        <option value="credito">Crédito</option>
                        <option value="parcial">Pago Parcial</option>
                    </x-select>
                    <x-select name="account" label="Cuenta">
                        <option value="caja">Caja</option>
                        <option value="banco">Banco</option>
                    </x-select>
                </div>

                <div class="mt-4">
                    <x-input label="Observaciones" placeholder="Agregar notas..." />
                </div>

                <div class="mt-4 space-y-2">
                    <x-btn variant="outline" class="w-full" icon="document">Guardar como Borrador</x-btn>
                    <x-btn variant="primary" class="w-full" icon="check">Registrar Compra</x-btn>
                </div>
            </x-card>
        </div>
    </div>
@endsection
