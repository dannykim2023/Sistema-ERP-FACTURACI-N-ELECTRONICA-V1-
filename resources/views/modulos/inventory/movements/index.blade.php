@extends('layouts.app')

@section('title', 'Movimientos de Stock')

@section('page-header')
    <x-page-header title="Movimientos de Stock" description="Historial de entradas y salidas de inventario">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="download">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-movement')">Nuevo Movimiento</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Entradas del Mes" value="S/ 45,230" icon="arrow-down" color="success" href="#" />
        <x-widget title="Salidas del Mes" value="S/ 32,150" icon="arrow-up" color="danger" href="#" />
        <x-widget title="Ajuste de Stock" value="12" icon="adjustments" color="warning" href="#" />
        <x-widget title="Transferencias" value="5" icon="arrow-right-left" color="primary" href="#" />
    </div>

    <x-card>
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2">
                <x-input type="search" placeholder="Buscar movimientos..." class="w-64" />
            </div>
            <div class="flex items-center gap-2">
                <x-select name="type" class="w-36">
                    <option value="">Todos los tipos</option>
                    <option value="entrada">Entrada</option>
                    <option value="salida">Salida</option>
                    <option value="ajuste">Ajuste</option>
                    <option value="transferencia">Transferencia</option>
                </x-select>
                <x-select name="period" class="w-36">
                    <option value="">Este mes</option>
                    <option value="today">Hoy</option>
                    <option value="week">Esta semana</option>
                    <option value="month">Este mes</option>
                    <option value="year">Este año</option>
                </x-select>
            </div>
        </div>

        <div class="overflow-x-auto -mx-5">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-surface-100">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Fecha</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Tipo</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Producto</th>
                        <th class="text-center px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Cantidad</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Referencia</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Usuario</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-50">
                    <tr class="hover:bg-surface-50/50 transition-colors group">
                        <td class="px-5 py-3.5 text-surface-600">10/03/2026 14:30</td>
                        <td class="px-5 py-3.5">
                            <x-badge text="Entrada" color="success" />
                        </td>
                        <td class="px-5 py-3.5">
                            <div>
                                <p class="font-medium text-surface-800">Cemento Sol 42.5kg</p>
                                <p class="text-xs text-surface-400">SKU: CEM-SOL-425</p>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="text-green-600 font-medium">+50</span>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">OC-2026-0156</td>
                        <td class="px-5 py-3.5 text-surface-600">Admin</td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors" title="Ver Detalles">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors group">
                        <td class="px-5 py-3.5 text-surface-600">10/03/2026 11:15</td>
                        <td class="px-5 py-3.5">
                            <x-badge text="Salida" color="danger" />
                        </td>
                        <td class="px-5 py-3.5">
                            <div>
                                <p class="font-medium text-surface-800">Tornillo 2" Zincado</p>
                                <p class="text-xs text-surface-400">SKU: TOR-ZIN-002</p>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="text-red-600 font-medium">-100</span>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">F001-0001245</td>
                        <td class="px-5 py-3.5 text-surface-600">Admin</td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors" title="Ver Detalles">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors group">
                        <td class="px-5 py-3.5 text-surface-600">09/03/2026 16:45</td>
                        <td class="px-5 py-3.5">
                            <x-badge text="Ajuste" color="warning" />
                        </td>
                        <td class="px-5 py-3.5">
                            <div>
                                <p class="font-medium text-surface-800">Pintura Latex Blanca 4L</p>
                                <p class="text-xs text-surface-400">SKU: PIN-LAT-BLA</p>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="text-amber-600 font-medium">+3</span>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">Inventario físico</td>
                        <td class="px-5 py-3.5 text-surface-600">Admin</td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors" title="Ver Detalles">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors group">
                        <td class="px-5 py-3.5 text-surface-600">09/03/2026 10:00</td>
                        <td class="px-5 py-3.5">
                            <x-badge text="Transferencia" color="primary" />
                        </td>
                        <td class="px-5 py-3.5">
                            <div>
                                <p class="font-medium text-surface-800">Laptop Dell Inspiron</p>
                                <p class="text-xs text-surface-400">SKU: LAP-DEL-001</p>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="text-primary-600 font-medium">2</span>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">Almacén A → B</td>
                        <td class="px-5 py-3.5 text-surface-600">Admin</td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors" title="Ver Detalles">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors group">
                        <td class="px-5 py-3.5 text-surface-600">08/03/2026 15:20</td>
                        <td class="px-5 py-3.5">
                            <x-badge text="Entrada" color="success" />
                        </td>
                        <td class="px-5 py-3.5">
                            <div>
                                <p class="font-medium text-surface-800">Tubos PVC 1/2" x 5m</p>
                                <p class="text-xs text-surface-400">SKU: TUB-PVC-012</p>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="text-green-600 font-medium">+100</span>
                        </td>
                        <td class="px-5 py-3.5 text-surface-600">OC-2026-0155</td>
                        <td class="px-5 py-3.5 text-surface-600">Admin</td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-1.5 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors" title="Ver Detalles">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex items-center justify-between">
            <p class="text-sm text-surface-500">Mostrando 1-5 de 156 movimientos</p>
            <div class="flex items-center gap-2">
                <x-btn variant="outline" size="sm">Anterior</x-btn>
                <x-btn variant="outline" size="sm">1</x-btn>
                <x-btn variant="outline" size="sm">2</x-btn>
                <x-btn variant="outline" size="sm">3</x-btn>
                <x-btn variant="outline" size="sm">...</x-btn>
                <x-btn variant="outline" size="sm">32</x-btn>
                <x-btn variant="outline" size="sm">Siguiente</x-btn>
            </div>
        </div>
    </x-card>

    <x-modal id="movement" title="Nuevo Movimiento de Stock" size="md">
        <div x-data="movementForm()">
            <form id="movement-form" @submit.prevent="submitForm()">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select x-model="form.type" name="type" label="Tipo de Movimiento">
                        <option value="">Seleccionar</option>
                        <option value="entrada">Entrada</option>
                        <option value="salida">Salida</option>
                        <option value="transferencia">Transferencia</option>
                    </x-select>
                    <x-select x-model="form.warehouse" name="warehouse" label="Almacén">
                        <option value="">Seleccionar</option>
                        <option value="principal">Almacén Principal</option>
                        <option value="secundario">Almacén Secundario</option>
                    </x-select>
                    <div class="md:col-span-2">
                        <x-select x-model="form.product" name="product" label="Producto">
                            <option value="">Seleccionar</option>
                            <option value="1">Cemento Sol 42.5kg</option>
                            <option value="2">Tornillo 2" Zincado</option>
                            <option value="3">Pintura Latex Blanca 4L</option>
                        </x-select>
                    </div>
                    <x-input x-model="form.quantity" label="Cantidad" type="number" placeholder="0" />
                    <x-input x-model="form.reference" label="Referencia" placeholder="OC-2026-XXXX" />
                    <div class="md:col-span-2">
                        <x-textarea x-model="form.observation" label="Observación" placeholder="Detalles adicionales..." rows="2" />
                    </div>
                </div>
            </form>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-movement')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" @click="submitMovement()">Registrar Movimiento</x-btn>
        </x-slot:footer>
    </x-modal>

    <script>
    function movementForm() {
        return {
            form: { type: '', warehouse: '', product: '', quantity: '', reference: '', observation: '' },
            submitMovement() { 
                console.log('Movimiento:', this.form); 
                $dispatch('close-modal-movement'); 
            }
        }
    }
    </script>
@endsection
