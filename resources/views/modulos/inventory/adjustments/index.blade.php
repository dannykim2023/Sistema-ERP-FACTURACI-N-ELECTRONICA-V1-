@extends('layouts.app')
@section('title', 'Ajustes de Inventario')
@section('page-header')
    <x-page-header title="Ajustes de Inventario" description="Registra ajustes de stock">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-adjustment')">Nuevo Ajuste</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection
@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Producto'],
            ['label' => 'Almacén'],
            ['label' => 'Stock Actual'],
            ['label' => 'Nuevo Stock'],
            ['label' => 'Motivo'],
            ['label' => 'Fecha'],
            ['label' => 'Usuario']
        ]">
            <tr class="hover:bg-surface-50/50 transition-colors group">
                <td class="px-4 py-3.5 text-surface-800 font-medium">Cemento Sol 42.5kg</td>
                <td class="px-4 py-3.5 text-surface-600">Almacén Principal</td>
                <td class="px-4 py-3.5 text-surface-600">50</td>
                <td class="px-4 py-3.5 text-green-600 font-semibold">+10</td>
                <td class="px-4 py-3.5 text-surface-600">Inventario físico</td>
                <td class="px-4 py-3.5 text-surface-600">10/03/2026</td>
                <td class="px-4 py-3.5 text-surface-600">Admin</td>
            </tr>
        </x-table>
    </x-card>

    <x-modal id="adjustment" title="Nuevo Ajuste de Inventario" size="md">
        <div x-data="adjustmentForm()">
            <form id="adjustment-form" @submit.prevent="submitForm()">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select x-model="form.product" name="product" label="Producto">
                        <option value="">Seleccionar</option>
                        <option value="1">Cemento Sol 42.5kg</option>
                        <option value="2">Tornillo 2" Zincado</option>
                        <option value="3">Pintura Latex Blanca 4L</option>
                    </x-select>
                    <x-select x-model="form.warehouse" name="warehouse" label="Almacén">
                        <option value="">Seleccionar</option>
                        <option value="principal">Almacén Principal</option>
                        <option value="secundario">Almacén Secundario</option>
                    </x-select>
                    <x-input x-model="form.currentStock" label="Stock Actual" type="number" placeholder="0" readonly />
                    <x-input x-model="form.newStock" label="Nuevo Stock" type="number" placeholder="0" />
                    <div class="md:col-span-2">
                        <x-select x-model="form.reason" name="reason" label="Motivo">
                            <option value="">Seleccionar</option>
                            <option value="inventario">Inventario físico</option>
                            <option value="deterioro">Producto deteriorado</option>
                            <option value="robo">Mercadería robada</option>
                            <option value="error">Error de registro</option>
                            <option value="otro">Otro</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-2">
                        <x-textarea x-model="form.observation" label="Observación" placeholder="Detalles adicionales..." rows="2" />
                    </div>
                </div>
            </form>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-adjustment')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" @click="submitAdjustment()">Registrar Ajuste</x-btn>
        </x-slot:footer>
    </x-modal>

    <script>
    function adjustmentForm() {
        return {
            form: { product: '', warehouse: '', currentStock: '', newStock: '', reason: '', observation: '' },
            submitAdjustment() { 
                console.log('Ajuste:', this.form); 
                $dispatch('close-modal-adjustment'); 
            }
        }
    }
    </script>
@endsection
