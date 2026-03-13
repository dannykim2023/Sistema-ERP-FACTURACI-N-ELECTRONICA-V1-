@extends('layouts.app')
@section('title', 'Notas de Crédito Proveedor')
@section('page-header')
    <x-page-header title="Notas de Crédito Proveedor" description="Gestiona notas de crédito de proveedores">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('purchases.credit-notes.create') }}">Nueva Nota de Crédito</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Número'],
            ['label' => 'Proveedor'],
            ['label' => 'Factura'],
            ['label' => 'Motivo'],
            ['label' => 'Fecha'],
            ['label' => 'Monto', 'class' => 'text-right']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">NCP-0001</td>
                <td class="px-4 py-3.5 text-surface-600">Proveedores del Norte S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">FC-000040</td>
                <td class="px-4 py-3.5 text-surface-600">Devolución</td>
                <td class="px-4 py-3.5 text-surface-600">05/03/2026</td>
                <td class="px-4 py-3.5 text-right font-semibold text-red-600">-S/ 450.00</td>
            </tr>
        </x-table>
    </x-card>
@endsection
