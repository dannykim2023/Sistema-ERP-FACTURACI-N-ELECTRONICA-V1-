@extends('layouts.app')
@section('title', 'Comunicaciones de Baja')
@section('page-header')
    <x-page-header title="Comunicaciones de Baja" description="Comunicados de baja de comprobantes">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus">Nueva Comunicación</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Número'],
            ['label' => 'Comprobante'],
            ['label' => 'Motivo'],
            ['label' => 'Fecha'],
            ['label' => 'Estado SUNAT'],
            ['label' => '', 'class' => 'w-20']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">RA-000001</td>
                <td class="px-4 py-3.5 text-surface-600">F001-000118</td>
                <td class="px-4 py-3.5 text-surface-600">Error en cliente</td>
                <td class="px-4 py-3.5 text-surface-600">08/03/2026</td>
                <td class="px-4 py-3.5"><x-badge text="Aceptada" color="success" /></td>
                <td class="px-4 py-3.5 text-right">
                    <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                </td>
            </tr>
        </x-table>
    </x-card>
@endsection
