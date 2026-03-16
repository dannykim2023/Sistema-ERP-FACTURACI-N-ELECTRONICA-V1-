@extends('layouts.app')
@section('title', 'Nueva Factura Recurrente')
@section('page-header')
    <x-page-header title="Nueva Factura Recurrente" description="Configura un patrón de emisión automática para tus clientes habituales">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('sales.recurring.index') }}">
                Cancelar
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="max-w-full mx-auto">
        <x-invoice-form 
            type="factura" 
            :showTypeToggle="true" 
            :contacts="$contacts"
            :products="$products"
            :storeRoute="route('sales.recurring.store')"
            :indexRoute="route('sales.recurring.index')"
        >
            <x-slot:top>
                {{-- Configuración Simple de Recurrencia --}}
                <x-card class="mb-6">
                    <div class="p-6">
                        <h3 class="text-sm font-bold text-surface-800 uppercase tracking-wider mb-5 flex items-center gap-2">
                            <x-icon name="arrow-path" class="w-4 h-4 text-primary-500" />
                            Ajustes de Recurrencia
                        </h3>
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
                                <label class="block text-xs font-bold text-surface-500 uppercase mb-2">Fecha de Inicio</label>
                                <x-input name="start_date" type="date" x-model="startDate" />
                            </div>
                            <div class="md:col-span-2 lg:col-span-1 flex items-end">
                                <div class="w-full p-3 bg-surface-50 rounded-xl border border-surface-200 flex items-center gap-3">
                                    <x-icon name="information-circle" class="w-5 h-5 text-primary-500" />
                                    <p class="text-xs text-surface-600 font-medium">
                                        Generación <strong x-text="frequency"></strong> desde <strong x-text="startDate"></strong>.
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
