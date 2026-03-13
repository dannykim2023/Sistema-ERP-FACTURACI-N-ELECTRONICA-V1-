@extends('layouts.app')
@section('title', 'Facturas Recurrentes')
@section('page-header')
    <x-page-header title="Facturas Recurrentes" description="Gestiona facturas automáticas">
        <x-slot:actions>
            <a href="{{ route('sales.recurring.create') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-primary-500 rounded hover:bg-primary-600 transition-colors shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Nueva Recurrencia
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Cliente'],
            ['label' => 'Frecuencia'],
            ['label' => 'Monto'],
            ['label' => 'Próxima Fecha'],
            ['label' => 'Estado'],
            ['label' => '', 'class' => 'w-24']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-800 font-medium">Comercial Andina S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">Mensual</td>
                <td class="px-4 py-3.5 text-surface-800 font-semibold">S/ 1,250.00</td>
                <td class="px-4 py-3.5 text-surface-600">15/04/2026</td>
                <td class="px-4 py-3.5"><x-badge text="Activa" color="success" /></td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <a href="{{ route('sales.recurring.edit', 1) }}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></a>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-warning-500" title="Pausar"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-800 font-medium">Tech Solutions S.A.</td>
                <td class="px-4 py-3.5 text-surface-600">Quincenal</td>
                <td class="px-4 py-3.5 text-surface-800 font-semibold">S/ 850.00</td>
                <td class="px-4 py-3.5 text-surface-600">25/03/2026</td>
                <td class="px-4 py-3.5"><x-badge text="Activa" color="success" /></td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <a href="{{ route('sales.recurring.edit', 1) }}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></a>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-warning-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></button>
                    </div>
                </td>
            </tr>
        </x-table>
    </x-card>
@endsection
