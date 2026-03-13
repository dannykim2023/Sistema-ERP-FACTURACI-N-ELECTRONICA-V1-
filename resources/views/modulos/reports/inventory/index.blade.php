@extends('layouts.app')

@section('title', 'Reportes de Inventario')

@section('page-header')
    <x-page-header title="Reportes de Inventario" description="Analiza el estado del inventario">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="download">Exportar PDF</x-btn>
            <x-btn variant="outline" size="sm" icon="table">Exportar Excel</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Total Productos" value="274" icon="cube" color="primary" />
        <x-stat-card label="Valor Inventario" value="S/ 185,450.00" icon="currency" color="success" />
        <x-stat-card label="Stock Bajo" value="12" icon="exclamation" color="danger" />
        <x-stat-card label="Sin Stock" value="3" icon="x" color="danger" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <x-card title="Stock por Categoria">
            <div class="space-y-3">
                @foreach([
                    ['name' => 'Electronicos', 'count' => 45, 'percent' => 16, 'color' => 'blue'],
                    ['name' => 'Ferreteria', 'count' => 128, 'percent' => 47, 'color' => 'amber'],
                    ['name' => 'Pinturas', 'count' => 34, 'percent' => 12, 'color' => 'purple'],
                    ['name' => 'Plomeria', 'count' => 67, 'percent' => 25, 'color' => 'green'],
                ] as $cat)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-surface-50">
                        <span class="text-surface-700">{{ $cat['name'] }}</span>
                        <div class="flex items-center gap-3">
                            <span class="text-surface-400 text-sm">{{ $cat['count'] }} productos</span>
                            <div class="w-24 bg-surface-200 rounded-full h-2">
                                <div class="bg-{{ $cat['color'] }}-500 h-2 rounded-full" style="width: {{ $cat['percent'] }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>

        <x-card title="Productos con Problemas">
            <div class="space-y-3">
                @foreach([
                    ['name' => 'Laptop Dell Inspiron', 'sku' => 'LAP-DEL-001', 'stock' => 3, 'type' => 'bajo'],
                    ['name' => 'Mouse Inalambrico', 'sku' => 'MOU-WIR-012', 'stock' => 5, 'type' => 'bajo'],
                    ['name' => 'Teclado Mecanico RGB', 'sku' => 'TEC-MEC-003', 'stock' => 2, 'type' => 'bajo'],
                    ['name' => 'Monitor 24"', 'sku' => 'MON-24-001', 'stock' => 0, 'type' => 'sin'],
                    ['name' => 'Webcam HD', 'sku' => 'WEB-HD-002', 'stock' => 0, 'type' => 'sin'],
                ] as $prod)
                    <div class="flex items-center justify-between p-3 rounded-lg {{ $prod['type'] == 'sin' ? 'bg-red-50' : 'bg-amber-50' }}">
                        <div>
                            <p class="font-medium text-surface-800 text-sm">{{ $prod['name'] }}</p>
                            <p class="text-xs text-surface-400">{{ $prod['sku'] }}</p>
                        </div>
                        <span class="font-bold {{ $prod['type'] == 'sin' ? 'text-red-600' : 'text-amber-600' }}">
                            {{ $prod['stock'] }} und
                        </span>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>

    <x-card title="Inventario por Producto">
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2">
                <x-input type="search" placeholder="Buscar producto..." class="w-64" />
            </div>
            <div class="flex items-center gap-2">
                <x-select name="category" class="w-40">
                    <option value="">Todas las categorias</option>
                    <option value="electronicos">Electronicos</option>
                    <option value="ferreteria">Ferreteria</option>
                    <option value="pinturas">Pinturas</option>
                </x-select>
                <x-select name="status" class="w-36">
                    <option value="">Todos los estados</option>
                    <option value="normal">Normal</option>
                    <option value="bajo">Stock Bajo</option>
                    <option value="sin">Sin Stock</option>
                </x-select>
            </div>
        </div>

        <div class="overflow-x-auto -mx-5">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-surface-100">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Producto</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">SKU</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Categoria</th>
                        <th class="text-center px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Stock</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Costo Unit.</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider">Valor Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-50">
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 font-medium text-surface-800">Cemento Sol 42.5kg</td>
                        <td class="px-5 py-3.5 text-surface-600">CEM-SOL-425</td>
                        <td class="px-5 py-3.5"><x-badge text="Ferreteria" color="amber" /></td>
                        <td class="px-5 py-3.5 text-center">120</td>
                        <td class="px-5 py-3.5 text-right">S/ 25.00</td>
                        <td class="px-5 py-3.5 text-right font-semibold">S/ 3,000.00</td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 font-medium text-surface-800">Tubos PVC 1/2" x 5m</td>
                        <td class="px-5 py-3.5 text-surface-600">TUB-PVC-012</td>
                        <td class="px-5 py-3.5"><x-badge text="Plomeria" color="green" /></td>
                        <td class="px-5 py-3.5 text-center">85</td>
                        <td class="px-5 py-3.5 text-right">S/ 15.00</td>
                        <td class="px-5 py-3.5 text-right font-semibold">S/ 1,275.00</td>
                    </tr>
                    <tr class="hover:bg-surface-50/50 transition-colors">
                        <td class="px-5 py-3.5 font-medium text-surface-800">Pintura Latex Blanca 4L</td>
                        <td class="px-5 py-3.5 text-surface-600">PIN-LAT-BLA</td>
                        <td class="px-5 py-3.5"><x-badge text="Pinturas" color="purple" /></td>
                        <td class="px-5 py-3.5 text-center">45</td>
                        <td class="px-5 py-3.5 text-right">S/ 45.00</td>
                        <td class="px-5 py-3.5 text-right font-semibold">S/ 2,025.00</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
