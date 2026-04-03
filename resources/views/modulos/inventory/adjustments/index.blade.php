@extends('layouts.app')

@section('title', 'Ajustes de Inventario')

@section('page-header')
    <x-page-header title="Ajustes de Inventario" description="Historial de ajustes manuales de stock realizados en tus almacenes">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray">Reporte</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('inventory.inventory-adjustments.create') }}">Nuevo Ajuste</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-card :padding="false">
        <x-table :headers="[
            ['label' => 'Producto'],
            ['label' => 'Almacén'],
            ['label' => 'Tipo'],
            ['label' => 'Cant. Ajustada'],
            ['label' => 'Motivo / Comentario'],
            ['label' => 'Fecha'],
        ]" :paginator="$movements">
            @forelse($movements as $m)
                <tr class="hover:bg-surface-50/50 transition-colors group text-sm">
                    <td class="px-4 py-4">
                        <div class="flex flex-col">
                            <span class="font-bold text-surface-900">{{ $m->product->name }}</span>
                            <span class="text-[10px] text-surface-400 font-mono">{{ $m->product->sku }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-surface-600 font-medium">{{ $m->warehouse->name }}</td>
                    <td class="px-4 py-4">
                        <x-badge :text="ucfirst($m->type)" :color="$m->type === 'ingreso' ? 'success' : 'danger'" size="sm" />
                    </td>
                    <td class="px-4 py-4 font-black">
                        <span class="{{ $m->type === 'ingreso' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $m->type === 'ingreso' ? '+' : '-' }}{{ number_format($m->quantity, 2) }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-surface-500 italic max-w-xs truncate" title="{{ $m->reason }}">
                        {{ str_replace('Ajuste MASIVO: ', '', $m->reason) }}
                    </td>
                    <td class="px-4 py-4 text-surface-400 font-medium">
                        {{ $m->created_at ? $m->created_at->format('d/m/Y H:i') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-surface-400 italic">No hay ajustes registrados recientemente.</td>
                </tr>
            @endforelse
        </x-table>
    </x-card>
@endsection
