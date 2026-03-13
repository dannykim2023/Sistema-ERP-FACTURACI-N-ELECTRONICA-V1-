@extends('layouts.app')
@section('title', 'Facturas de Compra')
@section('page-header')
    <x-page-header title="Facturas de Compra" description="Gestiona facturas de proveedores">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('purchases.bills.create') }}">Nueva Compra</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <input type="text" placeholder="Buscar..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
            </div>
        </div>
        <x-table :headers="[
            ['label' => 'Número'],
            ['label' => 'Proveedor'],
            ['label' => 'Fecha'],
            ['label' => 'Total', 'class' => 'text-right'],
            ['label' => 'Estado'],
            ['label' => '', 'class' => 'w-24']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">FC-000045</td>
                <td class="px-4 py-3.5 text-surface-600">Proveedores del Norte S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">09/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 2,800.00</td>
                <td class="px-4 py-3.5"><x-badge text="Pagada" color="success" /></td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">FC-000044</td>
                <td class="px-4 py-3.5 text-surface-600">Ferretería Industrial E.I.R.L.</td>
                <td class="px-4 py-3.5 text-surface-600">08/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 1,450.00</td>
                <td class="px-4 py-3.5"><x-badge text="Pendiente" color="warning" /></td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                    </div>
                </td>
            </tr>
        </x-table>
    </x-card>
@endsection
