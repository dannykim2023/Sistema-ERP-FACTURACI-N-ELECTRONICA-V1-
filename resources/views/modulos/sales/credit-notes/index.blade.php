@extends('layouts.app')
@section('title', 'Notas de Crédito')
@section('page-header')
    <x-page-header title="Notas de Crédito" description="Gestiona notas de crédito emitidas">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.credit-notes.create') }}">Nueva Nota de Crédito</x-btn>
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
            ['label' => 'Factura'],
            ['label' => 'Cliente'],
            ['label' => 'Motivo'],
            ['label' => 'Fecha'],
            ['label' => 'Monto', 'class' => 'text-right'],
            ['label' => 'Estado SUNAT'],
            ['label' => '', 'class' => 'w-20']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">NC01-000012</td>
                <td class="px-4 py-3.5 text-surface-600">F001-000120</td>
                <td class="px-4 py-3.5 text-surface-600">Tech Solutions S.A.</td>
                <td class="px-4 py-3.5 text-surface-600">Devolución</td>
                <td class="px-4 py-3.5 text-surface-600">09/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-red-600">-S/ 850.00</td>
                <td class="px-4 py-3.5"><x-badge text="Aceptada" color="success" /></td>
                <td class="px-4 py-3.5 text-right">
                    <a href="{{ route('sales.credit-notes.show', 1) }}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></a>
                </td>
            </tr>
        </x-table>
    </x-card>
@endsection
