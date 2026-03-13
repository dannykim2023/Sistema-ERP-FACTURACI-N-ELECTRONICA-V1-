@extends('layouts.app')
@section('title', 'Caja')
@section('page-header')
    <x-page-header title="Caja" description="Movimientos de caja">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus">Registrar Ingreso</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-widget title="Saldo Actual" value="S/ 5,230.00" icon="banknotes" color="success" href="#" />
        <x-widget title="Ingresos del Mes" value="S/ 15,420.00" icon="arrow-trending-up" color="primary" href="#" />
        <x-widget title="Egresos del Mes" value="S/ 8,650.00" icon="arrow-trending-down" color="danger" href="#" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" placeholder="Buscar movimiento..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <select class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Todos los tipos</option>
                    <option>Ingreso</option>
                    <option>Egreso</option>
                </select>
            </div>
        </div>
        <x-table :headers="[
            ['label' => 'Fecha'],
            ['label' => 'Tipo'],
            ['label' => 'Descripción'],
            ['label' => 'Referencia'],
            ['label' => 'Monto', 'class' => 'text-right']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5"><x-badge text="Ingreso" color="success" /></td>
                <td class="px-4 py-3.5 text-surface-800">Venta F001-000124</td>
                <td class="px-4 py-3.5 text-surface-500">F001-000124</td>
                <td class="px-4 py-3.5 text-right font-semibold text-green-600">+S/ 1,250.00</td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5"><x-badge text="Ingreso" color="success" /></td>
                <td class="px-4 py-3.5 text-surface-800">Venta B001-000089</td>
                <td class="px-4 py-3.5 text-surface-500">B001-000089</td>
                <td class="px-4 py-3.5 text-right font-semibold text-green-600">+S/ 450.00</td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">09/03/2026</td>
                <td class="px-4 py-3.5"><x-badge text="Egreso" color="danger" /></td>
                <td class="px-4 py-3.5 text-surface-800">Compra a Proveedores del Norte</td>
                <td class="px-4 py-3.5 text-surface-500">OC-000045</td>
                <td class="px-4 py-3.5 text-right font-semibold text-red-600">-S/ 2,800.00</td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">09/03/2026</td>
                <td class="px-4 py-3.5"><x-badge text="Ingreso" color="success" /></td>
                <td class="px-4 py-3.5 text-surface-800">Pago Factura F001-000120</td>
                <td class="px-4 py-3.5 text-surface-500">-</td>
                <td class="px-4 py-3.5 text-right font-semibold text-green-600">+S/ 3,200.00</td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">08/03/2026</td>
                <td class="px-4 py-3.5"><x-badge text="Egreso" color="danger" /></td>
                <td class="px-4 py-3.5 text-surface-800">Pago servicios básicos</td>
                <td class="px-4 py-3.5 text-surface-500">-</td>
                <td class="px-4 py-3.5 text-right font-semibold text-red-600">-S/ 450.00</td>
            </tr>
        </x-table>
        <div class="flex items-center justify-between px-4 py-3 border-t border-surface-100">
            <p class="text-sm text-surface-400">Mostrando <span class="font-medium text-surface-600">1</span> a <span class="font-medium text-surface-600">5</span> de <span class="font-medium text-surface-600">45</span></p>
            <div class="flex items-center gap-1">
                <button class="px-3 py-1.5 rounded-lg text-sm text-surface-400 cursor-not-allowed">Anterior</button>
                <button class="px-3 py-1.5 rounded-lg text-sm bg-primary-500 text-white font-medium">1</button>
                <button class="px-3 py-1.5 rounded-lg text-sm text-surface-600 hover:bg-surface-100">Siguiente</button>
            </div>
        </div>
    </x-card>
@endsection
