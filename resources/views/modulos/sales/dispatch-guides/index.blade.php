@extends('layouts.app')
@section('title', 'Guías de Remisión')
@section('page-header')
    <x-page-header title="Guías de Remisión" description="Gestiona guías de remisión electrónicas">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.dispatch-guides.create') }}">Nueva Guía</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Número'],
            ['label' => 'Cliente'],
            ['label' => 'Origen'],
            ['label' => 'Destino'],
            ['label' => 'Transportista'],
            ['label' => 'Fecha'],
            ['label' => '', 'class' => 'w-20']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5 font-medium text-surface-800">T001-000089</td>
                <td class="px-4 py-3.5 text-surface-600">Comercial Andina S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">Av. Principal 123</td>
                <td class="px-4 py-3.5 text-surface-600">Av. Las Flores 456</td>
                <td class="px-4 py-3.5 text-surface-600">Transportes Lima S.A.C.</td>
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5 text-right">
                    <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg></button>
                </td>
            </tr>
        </x-table>
    </x-card>
@endsection
