@extends('layouts.app')

@section('title', 'Usuarios')

@section('page-header')
    <x-page-header title="Usuarios" description="Gestiona los usuarios del sistema">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus">Nuevo Usuario</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Total Usuarios" value="8" icon="users" color="primary" />
        <x-stat-card label="Usuarios Activos" value="6" icon="user-check" color="success" />
        <x-stat-card label="Administradores" value="2" icon="shield" color="warning" />
    </div>

    <x-card>
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2">
                <x-input type="search" placeholder="Buscar usuarios..." class="w-64" />
            </div>
            <div class="flex items-center gap-2">
                <x-select name="role" class="w-36">
                    <option value="">Todos los roles</option>
                    <option value="admin">Administrador</option>
                    <option value="vendedor">Vendedor</option>
                    <option value="almacen">Almacenero</option>
                </x-select>
                <x-select name="status" class="w-36">
                    <option value="">Todos los estados</option>
                    <option value="active">Activo</option>
                    <option value="inactive">Inactivo</option>
                </x-select>
            </div>
        </div>

        <div class="overflow-x-auto -mx-5">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-surface-100">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Usuario</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Email</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Rol</th>
                        <th class="text-center px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Estado</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Ultimo Acceso</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-50">
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-lg flex items-center justify-center text-white font-semibold">
                                    AD
                                </div>
                                <div>
                                    <p class="font-medium text-surface-800">Admin Principal</p>
                                    <p class="text-xs text-surface-400">Administrador</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">admin@empresa.com</td>
                        <td class="px-5 py-3.5"><x-badge text="Administrador" color="danger" /></td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Activo" color="success" /></td>
                        <td class="px-5 py-3.5 text-surface-600">Ahora</td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center text-white font-semibold">
                                    MR
                                </div>
                                <div>
                                    <p class="font-medium text-surface-800">Maria Rodriguez</p>
                                    <p class="text-xs text-surface-400">Vendedor</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">maria@empresa.com</td>
                        <td class="px-5 py-3.5"><x-badge text="Vendedor" color="primary" /></td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Activo" color="success" /></td>
                        <td class="px-5 py-3.5 text-surface-600">Hace 2 horas</td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-lg flex items-center justify-center text-white font-semibold">
                                    JC
                                </div>
                                <div>
                                    <p class="font-medium text-surface-800">Juan Carlos Perez</p>
                                    <p class="text-xs text-surface-400">Almacenero</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">juan@empresa.com</td>
                        <td class="px-5 py-3.5"><x-badge text="Almacenero" color="amber" /></td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Activo" color="success" /></td>
                        <td class="px-5 py-3.5 text-surface-600">Ayer</td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-surface-400 to-surface-600 rounded-lg flex items-center justify-center text-white font-semibold">
                                    LU
                                </div>
                                <div>
                                    <p class="font-medium text-surface-800">Luis Ulloa</p>
                                    <p class="text-xs text-surface-400">Vendedor</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">luis@empresa.com</td>
                        <td class="px-5 py-3.5"><x-badge text="Vendedor" color="primary" /></td>
                        <td class="px-5 py-3.5 text-center"><x-badge text="Inactivo" color="danger" /></td>
                        <td class="px-5 py-3.5 text-surface-400">-</td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-surface-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-green-500 hover:text-green-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
