@extends('layouts.app')
@section('title', 'Editar Factura Recurrente')
@section('page-header')
    <x-page-header title="Editar Factura Recurrente" description="Modifica los detalles de tu plantilla de facturación automática">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('sales.recurring.index') }}">
                Volver
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="max-w-full mx-auto">
        <x-invoice-form 
            :type="$recurringInvoice->type" 
            :showTypeToggle="true" 
            :contacts="$contacts"
            :products="$products"
            :storeRoute="route('sales.recurring.update', $recurringInvoice, false)"
            :updateRoute="route('sales.recurring.update', $recurringInvoice, false)"
            :indexRoute="route('sales.recurring.index', [], false)"
            :initialData="$initialData"
        >
            <x-slot:top>
                {{-- Configuración Simple de Recurrencia --}}
                <x-card class="mb-6">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-sm font-bold text-surface-800 uppercase tracking-wider flex items-center gap-2">
                                <x-icon name="arrow-path" class="w-4 h-4 text-primary-500" />
                                Ajustes de la Plantilla
                            </h3>
                            <x-badge text="ID #{{ $recurringInvoice->id }}" variant="info" />
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-surface-500 uppercase mb-2">Frecuencia</label>
                                <x-select name="frequency" x-model="frequency">
                                    <option value="semanal">Semanal</option>
                                    <option value="quincenal">Quincenal</option>
                                    <option value="mensual">Mensual</option>
                                    <option value="bimestral">Bimestral</option>
                                    <option value="trimestral">Trimestral</option>
                                    <option value="semestral">Semestral</option>
                                    <option value="anual">Anual</option>
                                </x-select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-surface-500 uppercase mb-2">Fecha de Próxima Emisión</label>
                                <x-input name="start_date" type="date" x-model="startDate" />
                            </div>
                            <div class="md:col-span-2 lg:col-span-1 flex items-end">
                                <div class="w-full p-3 bg-amber-50 rounded-xl border border-amber-200 flex items-center gap-3">
                                    <x-icon name="exclamation-triangle" class="w-5 h-5 text-amber-500 flex-shrink-0" />
                                    <p class="text-xs text-amber-700 font-medium">
                                        Cambios afectan solo a facturas futuras.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </x-card>
            </x-slot:top>
        </x-invoice-form>
    </div>
@endsection
