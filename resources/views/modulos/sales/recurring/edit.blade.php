@extends('layouts.app')
@section('title', 'Editar Factura Recurrente')
@section('page-header')
    <x-page-header title="Editar Factura Recurrente" description="Edita la plantilla de facturación automática">
        <x-slot:actions>
            <a href="{{ route('sales.recurring.index') }}"
                class="px-3 py-1.5 text-sm font-medium text-surface-600 bg-white border border-surface-300 rounded hover:bg-surface-50 transition-colors shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <form class="mx-auto space-y-6">

        <!-- Header: Dos Columnas -->
        <div class="bg-white border border-surface-200 rounded-lg p-6 shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- Columna Izquierda: Datos del Documento -->
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold text-surface-800 border-b border-surface-200 pb-2">Datos del Documento
                    </h3>

                    <!-- Fila 1: Tipo documento, Numeración, Contacto -->
                    <div class="grid grid-cols-3 gap-4">
                        <!-- Tipo de documento (Toggle) -->
                        <div class="space-y-1">
                            <label class="block text-xs text-surface-500 font-medium">Tipo de documento</label>
                            <div class="flex items-center rounded overflow-hidden border border-surface-300">
                                <button type="button"
                                    class="flex-1 py-2 text-xs text-center border-r border-surface-300 last:border-0 transition-colors bg-primary-500 text-white">
                                    Factura
                                </button>
                                <button type="button"
                                    class="flex-1 py-2 text-xs text-center transition-colors bg-white text-surface-600 hover:bg-surface-100">
                                    Boleta
                                </button>
                            </div>
                        </div>

                        <!-- Numeración -->
                        <div class="space-y-1">
                            <label class="block text-xs text-surface-500 font-medium">Numeración</label>
                            <select
                                class="w-full text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none">
                                <option selected>F001-0001</option>
                                <option>F001-0002</option>
                            </select>
                        </div>

                        <!-- Contacto -->
                        <div class="space-y-1">
                            <label class="block text-xs text-surface-500 font-medium">Contacto</label>
                            <select
                                class="w-full text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none">
                                <option value="">Buscar cliente...</option>
                                <option selected>Comercial Andina S.A.C.</option>
                            </select>
                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div class="space-y-1">
                        <label class="block text-xs text-surface-500 font-medium">Observaciones</label>
                        <textarea rows="3"
                            class="w-full text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none resize-none"
                            placeholder="Observaciones internas...">Facturación mensual de servicios de mantenimiento</textarea>
                    </div>

                    <!-- Notas de la factura -->
                    <div class="space-y-1">
                        <label class="block text-xs text-surface-500 font-medium">Notas de la factura</label>
                        <textarea rows="3"
                            class="w-full text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none resize-none"
                            placeholder="Notas visibles en el documento...">Gracias por su preferencia</textarea>
                    </div>
                </div>

                <!-- Columna Derecha: Lógica de Recurrencia -->
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold text-surface-800 border-b border-surface-200 pb-2">Lógica de
                        Recurrencia</h3>

                    <div class="space-y-3">
                        <!-- Fecha de inicio -->
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-xs text-surface-500 font-medium text-right">Fecha de inicio</label>
                            <input type="date"
                                class="flex-1 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none"
                                value="2026-01-01">
                        </div>

                        <!-- Fecha de finalización -->
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-xs text-surface-500 font-medium text-right">Fecha de
                                finalización</label>
                            <input type="date"
                                class="flex-1 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none"
                                value="2026-12-31">
                        </div>

                        <!-- Método de pago -->
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-xs text-surface-500 font-medium text-right">Método de pago</label>
                            <select
                                class="flex-1 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none">
                                <option selected>Contado</option>
                                <option>Crédito</option>
                            </select>
                        </div>

                        <!-- Plazo de pago -->
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-xs text-surface-500 font-medium text-right">Plazo de pago</label>
                            <select
                                class="flex-1 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none">
                                <option>Al contado</option>
                                <option selected>30 días</option>
                                <option>15 días</option>
                                <option>7 días</option>
                            </select>
                        </div>

                        <!-- Frecuencia (input numérico + select) -->
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-xs text-surface-500 font-medium text-right">Frecuencia</label>
                            <div class="flex-1 flex items-center gap-2">
                                <input type="number" min="1" value="1"
                                    class="w-16 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none text-center">
                                <select
                                    class="flex-1 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none">
                                    <option selected>Meses</option>
                                    <option>Días</option>
                                    <option>Semanas</option>
                                    <option>Años</option>
                                </select>
                            </div>
                        </div>

                        <!-- Lista de precios -->
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-xs text-surface-500 font-medium text-right">Lista de precios</label>
                            <select
                                class="flex-1 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none">
                                <option selected>General</option>
                                <option>Mayorista</option>
                            </select>
                        </div>

                        <!-- Moneda -->
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-xs text-surface-500 font-medium text-right">Moneda</label>
                            <select
                                class="flex-1 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none">
                                <option value="PEN" selected>PEN - Soles</option>
                                <option value="USD">USD - Dólares</option>
                            </select>
                        </div>

                        <!-- Almacén -->
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-xs text-surface-500 font-medium text-right">Almacén</label>
                            <select
                                class="flex-1 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none">
                                <option selected>Principal</option>
                            </select>
                        </div>

                        <!-- Tipo de operación -->
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-xs text-surface-500 font-medium text-right">Tipo de operación</label>
                            <select
                                class="flex-1 text-xs rounded border border-surface-300 px-3 py-2 text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 focus:border-primary-500 outline-none">
                                <option selected>Venta interna</option>
                                <option>Exportación</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Ítems -->
        <div class="bg-white border border-surface-200 rounded-lg shadow-sm overflow-hidden">
            <div class="border-b border-surface-100 bg-surface-50/50 px-4 py-3">
                <h3 class="text-sm font-semibold text-surface-800">Ítems de la Plantilla</h3>
            </div>

            <!-- Cabecera de la tabla -->
            <div
                class="flex text-[11px] font-bold text-surface-600 border-b border-surface-100 bg-surface-50/30 pb-2 pt-3 px-4">
                <div class="w-[25%] text-left">Ítem</div>
                <div class="w-[10%] text-left pl-2">Referencia</div>
                <div class="w-[12%] text-left pl-2">Precio unitario</div>
                <div class="w-[8%] text-left pl-2">Desc %</div>
                <div class="w-[12%] text-left pl-2">Impuesto</div>
                <div class="w-[20%] text-left pl-2">Descripción</div>
                <div class="w-[8%] text-center">Cantidad</div>
                <div class="w-[5%]"></div>
            </div>

            <!-- Filas de ejemplo -->
            <div class="divide-y divide-surface-100">
                <!-- Fila 1 -->
                <div class="py-3 px-4">
                    <div class="flex items-start gap-2">
                        <div class="w-[25%]">
                            <select
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 outline-none shadow-sm">
                                <option value="">Buscar ítem...</option>
                                <option selected>PROD001 - Laptop HP 240</option>
                                <option>PROD002 - Mouse Inalámbrico</option>
                            </select>
                        </div>
                        <div class="w-[10%]">
                            <input type="text" placeholder="-"
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-400 bg-surface-50 outline-none text-center"
                                value="HP-240" readonly>
                        </div>
                        <div class="w-[12%]">
                            <input type="number" step="0.01" placeholder="0.00"
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 outline-none text-right shadow-sm"
                                value="2500.00">
                        </div>
                        <div class="w-[8%]">
                            <input type="number" placeholder="0"
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-400 bg-surface-50 outline-none text-center"
                                value="0" readonly>
                        </div>
                        <div class="w-[12%]">
                            <select
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 outline-none shadow-sm">
                                <option selected>IGV (18%)</option>
                                <option>Exonerado</option>
                                <option>Inafecto</option>
                            </select>
                        </div>
                        <div class="w-[20%]">
                            <textarea rows="1" placeholder="Descripción..."
                                class="w-full rounded border border-surface-200 px-2 py-1 text-xs text-surface-600 outline-none focus:ring-1 focus:ring-primary-500 resize-none">Laptop HP 240 G8</textarea>
                        </div>
                        <div class="w-[8%]">
                            <input type="number" min="1" value="1"
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 outline-none text-center shadow-sm"
                                value="1">
                        </div>
                        <div class="w-[5%] flex items-start justify-center pt-1">
                            <button type="button" class="p-1 text-surface-300 hover:text-danger-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Fila 2 -->
                <div class="py-3 px-4">
                    <div class="flex items-start gap-2">
                        <div class="w-[25%]">
                            <select
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 outline-none shadow-sm">
                                <option value="">Buscar ítem...</option>
                                <option selected>PROD002 - Mouse Inalámbrico</option>
                            </select>
                        </div>
                        <div class="w-[10%]">
                            <input type="text" placeholder="-"
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-400 bg-surface-50 outline-none text-center"
                                value="MS-WL" readonly>
                        </div>
                        <div class="w-[12%]">
                            <input type="number" step="0.01" placeholder="0.00"
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 outline-none text-right shadow-sm"
                                value="45.00">
                        </div>
                        <div class="w-[8%]">
                            <input type="number" placeholder="0"
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-400 bg-surface-50 outline-none text-center"
                                value="10" readonly>
                        </div>
                        <div class="w-[12%]">
                            <select
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 outline-none shadow-sm">
                                <option selected>IGV (18%)</option>
                                <option>Exonerado</option>
                            </select>
                        </div>
                        <div class="w-[20%]">
                            <textarea rows="1" placeholder="Descripción..."
                                class="w-full rounded border border-surface-200 px-2 py-1 text-xs text-surface-600 outline-none focus:ring-1 focus:ring-primary-500 resize-none">Mouse inalámbrico Genius</textarea>
                        </div>
                        <div class="w-[8%]">
                            <input type="number" min="1" value="1"
                                class="w-full rounded border border-surface-200 px-2 py-1.5 text-xs text-surface-700 bg-white focus:ring-1 focus:ring-primary-500 outline-none text-center shadow-sm"
                                value="2">
                        </div>
                        <div class="w-[5%] flex items-start justify-center pt-1">
                            <button type="button" class="p-1 text-surface-300 hover:text-danger-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botón Agregar línea -->
            <div class="px-4 py-3 border-t border-surface-100">
                <button type="button"
                    class="text-xs font-semibold text-primary-500 hover:underline flex items-center gap-1">
                    + Agregar línea
                </button>
            </div>
        </div>

        <!-- Footer de Totales -->
        <div class="flex justify-end ">
            <div class="w-80 bg-white border border-surface-200 rounded-lg p-4 shadow-sm">
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-surface-600 font-medium">Subtotal</span>
                        <span class="text-surface-800 font-medium">S/ 2,545.00</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-surface-600 font-medium">Descuento</span>
                        <span class="text-surface-800 font-medium">S/ 9.00</span>
                    </div>
                    <div class="pt-2 mt-2 border-t border-surface-200">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-semibold text-surface-800">Total Plantilla</span>
                            <span class="text-lg font-bold text-surface-800">S/ 2,992.48</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bloque de Acciones -->
        <div class="bg-white border-t border-surface-200 p-4 flex justify-end gap-3">
            <a href="{{ route('sales.recurring.index') }}"
                class="px-6 py-2.5 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm">
                Cancelar
            </a>
            <button type="button"
                class="px-6 py-2.5 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm">
                Vista previa
            </button>
            <button type="submit"
                class="px-6 py-2.5 bg-primary-500 text-white font-medium rounded-lg hover:bg-primary-600 text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Actualizar Plantilla
            </button>
        </div>
    </form>
@endsection
