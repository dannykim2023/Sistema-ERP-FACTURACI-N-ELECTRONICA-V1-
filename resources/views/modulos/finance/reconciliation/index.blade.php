@extends('layouts.app')
@section('title', 'Conciliación Bancaria')
@section('page-header')
    <x-page-header title="Conciliación Bancaria" description="Concilia tus cuentas bancarias">
    </x-page-header>
@endsection
@section('content')
    <x-card title="Conciliación - Banco de Crédito">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha Inicio</label>
                <input type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha Fin</label>
                <input type="date" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
            </div>
            <div class="flex items-end">
                <x-btn variant="primary" class="w-full">Buscar Movimientos</x-btn>
            </div>
        </div>
        <x-table :headers="[
            ['label' => 'Fecha'],
            ['label' => 'Movimiento Sistema'],
            ['label' => 'Monto Sistema'],
            ['label' => 'Movimiento Banco'],
            ['label' => 'Monto Banco'],
            ['label' => 'Estado']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5 text-surface-800">Depósito</td>
                <td class="px-4 py-3.5 text-surface-800">S/ 1,250.00</td>
                <td class="px-4 py-3.5 text-surface-600">-</td>
                <td class="px-4 py-3.5 text-surface-400">-</td>
                <td class="px-4 py-3.5"><x-badge text="Pendiente" color="warning" /></td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">09/03/2026</td>
                <td class="px-4 py-3.5 text-surface-800">Transferencia</td>
                <td class="px-4 py-3.5 text-surface-800">S/ 500.00</td>
                <td class="px-4 py-3.5 text-surface-600">Transferencia</td>
                <td class="px-4 py-3.5 text-surface-600">S/ 500.00</td>
                <td class="px-4 py-3.5"><x-badge text="Conciliado" color="success" /></td>
            </tr>
        </x-table>
    </x-card>
@endsection
