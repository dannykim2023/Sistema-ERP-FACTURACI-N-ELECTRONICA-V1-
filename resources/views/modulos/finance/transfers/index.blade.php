@extends('layouts.app')
@section('title', 'Transferencias')
@section('page-header')
    <x-page-header title="Transferencias" description="Transferencias entre cuentas">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus">Nueva Transferencia</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Fecha'],
            ['label' => 'Cuenta Origen'],
            ['label' => 'Cuenta Destino'],
            ['label' => 'Monto', 'class' => 'text-right'],
            ['label' => '', 'class' => 'w-20']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5 text-surface-800">Banco de Crédito - 215-45678901</td>
                <td class="px-4 py-3.5 text-surface-800">Scotiabank - 345-78901234</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 5,000.00</td>
                <td class="px-4 py-3.5 text-right">
                    <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                </td>
            </tr>
        </x-table>
    </x-card>
@endsection
