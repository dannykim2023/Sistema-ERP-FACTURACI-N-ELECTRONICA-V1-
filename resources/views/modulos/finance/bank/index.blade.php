@extends('layouts.app')
@section('title', 'Bancos')
@section('page-header')
    <x-page-header title="Bancos" description="Gestiona las cuentas bancarias">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus">Nueva Cuenta</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-widget title="Total en Bancos" value="S/ 68,390.00" icon="building-library" color="primary" href="#" />
        <x-widget title="Banco de Crédito" value="S/ 42,150.00" icon="building-library" color="success" href="#" />
        <x-widget title="Scotiabank" value="S/ 26,240.00" icon="building-library" color="info" href="#" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" placeholder="Buscar cuenta..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
            </div>
        </div>
        <x-table :headers="[
            ['label' => 'Banco'],
            ['label' => 'Número de Cuenta'],
            ['label' => 'Tipo'],
            ['label' => 'Saldo', 'class' => 'text-right'],
            ['label' => '', 'class' => 'w-24']
        ]">
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-sm font-semibold">BCP</div>
                        <span class="font-medium text-surface-800">Banco de Crédito del Perú</span>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-surface-600 font-mono">215-45678901-0</td>
                <td class="px-4 py-3.5"><x-badge text="Cuenta Corriente" color="default" /></td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 42,150.00</td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center text-sm font-semibold">SCO</div>
                        <span class="font-medium text-surface-800">Scotiabank</span>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-surface-600 font-mono">345-78901234-5</td>
                <td class="px-4 py-3.5"><x-badge text="Cuenta de Ahorros" color="default" /></td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 26,240.00</td>
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-surface-50/50">
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-green-100 text-green-600 flex items-center justify-center text-sm font-semibold">INT</div>
                        <span class="font-medium text-surface-800">Interbank</span>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-surface-600 font-mono">500-12345678-9</td>
                <td class="px-4 py-3.5"><x-badge text="Cuenta Corriente" color="default" /></td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 0.00</td>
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
