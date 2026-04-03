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
    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" class="flex items-center gap-2">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar movimientos..." class="pl-10 pr-4 py-2 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 outline-none w-64">
                </div>
                <x-select name="type" class="w-36" onchange="this.form.submit()">
                    <option value="">Todos los tipos</option>
                    <option value="ingreso" {{ request('type') === 'ingreso' ? 'selected' : '' }}>Entrada</option>
                    <option value="salida" {{ request('type') === 'salida' ? 'selected' : '' }}>Salida</option>
                </x-select>
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'Fecha'],
            ['label' => 'Tipo'],
            ['label' => 'Producto'],
            ['label' => 'Cant.', 'class' => 'text-center'],
            ['label' => 'Motivo'],
            ['label' => 'Almacén'],
        ]">
            @forelse($movements as $m)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-5 py-3.5 text-surface-600">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3.5">
                        <x-badge :text="ucfirst($m->type)" :color="$m->type === 'ingreso' ? 'success' : 'danger'" />
                    </td>
                    <td class="px-5 py-3.5">
                        <div>
                            <p class="font-medium text-surface-800">{{ $m->product->name }}</p>
                            <p class="text-xs text-surface-400">SKU: {{ $m->product->sku }}</p>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 text-center font-bold {{ $m->type === 'ingreso' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $m->type === 'ingreso' ? '+' : '-' }}{{ $m->quantity }}
                    </td>
                    <td class="px-5 py-3.5 text-surface-600 text-xs">{{ $m->reason }}</td>
                    <td class="px-5 py-3.5 text-surface-600">{{ $m->warehouse->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-surface-400">No hay movimientos registrados.</td>
                </tr>
            @endforelse
        </x-table>

        @if($movements instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <x-pagination :paginator="$movements" />
        @endif
    </x-card>

    <x-modal id="movement" title="Nuevo Movimiento de Stock" size="md">
        <div class="p-4 text-center">
            <p class="text-surface-600 mb-4">Para movimientos directos, usa el módulo de **Ajustes de Inventario** o registra una **Compra/Venta** para actualizar el stock automáticamente.</p>
            <x-btn variant="primary" size="sm" href="{{ route('inventory.inventory-adjustments.index') }}">Ir a Ajustes</x-btn>
        </div>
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
