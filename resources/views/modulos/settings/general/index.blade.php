@extends('layouts.app')
@section('title', 'Configuración')
@section('page-header')
    <x-page-header title="Configuración" description="Configura las opciones del sistema">
    </x-page-header>
@endsection
@section('content')
    <div class="space-y-6">
        <x-card title="Datos de la Empresa">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Nombre de la Empresa</label>
                    <input type="text" value="Mi Empresa S.A.C." class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">RUC</label>
                    <input type="text" value="20123456789" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Dirección</label>
                    <input type="text" value="Av. Principal 123, Lima, Perú" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Teléfono</label>
                    <input type="text" value="+51 987 654 321" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Email</label>
                    <input type="email" value="contabilidad@miempresa.com" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
            </div>
        </x-card>

    <x-card title="Parámetros">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Moneda</label>
                    <select class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        <option>Soles (S/)</option>
                        <option>Dólares (USD)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">IGV (%)</label>
                    <input type="number" value="18" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Zona Horaria</label>
                    <select class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        <option>America/Lima</option>
                    </select>
                </div>
            </div>
        </x-card>

        <x-card title="Series de Comprobantes">
            <x-table :headers="[
                ['label' => 'Tipo'],
                ['label' => 'Serie'],
                ['label' => 'Número Actual'],
                ['label' => '', 'class' => 'w-20']
            ]">
                <tr class="hover:bg-surface-50/50">
                    <td class="px-4 py-3.5 text-surface-800">Factura</td>
                    <td class="px-4 py-3.5 font-mono text-surface-600">F001</td>
                    <td class="px-4 py-3.5 text-surface-800">000124</td>
                    <td class="px-4 py-3.5 text-right">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                    </td>
                </tr>
                <tr class="hover:bg-surface-50/50">
                    <td class="px-4 py-3.5 text-surface-800">Boleta</td>
                    <td class="px-4 py-3.5 font-mono text-surface-600">B001</td>
                    <td class="px-4 py-3.5 text-surface-800">000089</td>
                    <td class="px-4 py-3.5 text-right">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                    </td>
                </tr>
                <tr class="hover:bg-surface-50/50">
                    <td class="px-4 py-3.5 text-surface-800">Nota de Crédito</td>
                    <td class="px-4 py-3.5 font-mono text-surface-600">NC01</td>
                    <td class="px-4 py-3.5 text-surface-800">000012</td>
                    <td class="px-4 py-3.5 text-right">
                        <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                    </td>
                </tr>
            </x-table>
        </x-card>

    <x-card title="Usuarios del Sistema">
            <x-table :headers="[
                ['label' => 'Nombre'],
                ['label' => 'Email'],
                ['label' => 'Rol'],
                ['label' => 'Estado'],
                ['label' => '', 'class' => 'w-24']
            ]">
                <tr class="hover:bg-surface-50/50">
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center text-xs font-semibold">AD</div>
                            <span class="font-medium text-surface-800">Admin</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-600">admin@empresa.com</td>
                    <td class="px-4 py-3.5"><x-badge text="Administrador" color="primary" /></td>
                    <td class="px-4 py-3.5"><x-badge text="Activo" color="success" /></td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg></button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-50/50">
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xs font-semibold">VJ</div>
                            <span class="font-medium text-surface-800">Vendedor Juan</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-600">juan@empresa.com</td>
                    <td class="px-4 py-3.5"><x-badge text="Vendedor" color="default" /></td>
                    <td class="px-4 py-3.5"><x-badge text="Activo" color="success" /></td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg></button>
                        </div>
                    </td>
                </tr>
            </x-table>
        </x-card>

        <div class="flex justify-end">
            <x-btn variant="primary">Guardar Cambios</x-btn>
        </div>
    </div>
@endsection
