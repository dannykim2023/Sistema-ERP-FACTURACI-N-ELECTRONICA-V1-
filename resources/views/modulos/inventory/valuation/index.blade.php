@extends('layouts.app')
@section('title', 'Valor de Inventario')
@section('page-header')
    <x-page-header title="Valor de Inventario" description="Resumen del valor del inventario">
    </x-page-header>
@endsection
@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-widget title="Total Productos" value="245" icon="cube" color="primary" href="#" />
        <x-widget title="Valor Total" value="S/ 125,450.00" icon="currency-dollar" color="success" href="#" />
        <x-widget title="Cantidad Total" value="15,420" icon="numbers" color="info" href="#" />
    </div>

    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Producto'],
            ['label' => 'Categoría'],
            ['label' => 'Stock'],
            ['label' => 'Costo Unitario', 'class' => 'text-right'],
            ['label' => 'Valor Total', 'class' => 'text-right']
        ]">
            <tr class="hover:bg-surface-50/50 transition-colors group">
                <td class="px-4 py-3.5 text-surface-800 font-medium">Cemento Sol 42.5kg</td>
                <td class="px-4 py-3.5 text-surface-600">Cementos</td>
                <td class="px-4 py-3.5 text-surface-800">142</td>
                <td class="px-4 py-3.5 text-right text-surface-800">S/ 22.00</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 3,124.00</td>
            </tr>
            <tr class="hover:bg-surface-50/50 transition-colors group">
                <td class="px-4 py-3.5 text-surface-800 font-medium">Fierro 1/2" x 9m</td>
                <td class="px-4 py-3.5 text-surface-600">Fierros</td>
                <td class="px-4 py-3.5 text-surface-800">89</td>
                <td class="px-4 py-3.5 text-right text-surface-800">S/ 28.00</td>
                <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ 2,492.00</td>
            </tr>
        </x-table>
    </x-card>
@endsection
