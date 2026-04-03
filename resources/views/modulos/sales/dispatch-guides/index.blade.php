@extends('layouts.app')
@section('title', 'Guías de Remisión')
@section('page-header')
    <x-page-header title="Guías de Remisión" description="Controla el traslado de mercaderías">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.dispatch-guides.create') }}">Nueva Guía</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$search = $search ?? '';
$status = $status ?? '';
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
@endphp


@section('content')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Guías" :value="$counts['total']" icon="truck" color="primary" />
        <x-widget title="Aceptadas" :value="$counts['accepted']" icon="check-circle" color="success" />
        <x-widget title="En Tránsito" :value="$counts['pending']" icon="arrow-right-circle" color="info" />
        <x-widget title="Anuladas" :value="$counts['anulada']" icon="x-circle" color="danger" />
    </div>

    <div x-data="{ deleteUrl: '' }" @confirm-delete.window="if(deleteUrl) { $refs.deleteForm.action = deleteUrl; $refs.deleteForm.submit(); }">
        <form x-ref="deleteForm" method="POST" style="display: none;">
            @csrf @method('DELETE')
        </form>

        <x-card :padding="false">
            <div class="p-4 border-b border-surface-100">
                <form method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1 max-w-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" placeholder="Buscar por número o destinatario..." value="{{ $search }}" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    </div>
                    <select name="status" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                        <option value="">Todos los estados</option>
                        <option value="accepted" {{ $status == 'accepted' ? 'selected' : '' }}>Aceptada</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>En Tránsito</option>
                        <option value="delivered" {{ $status == 'delivered' ? 'selected' : '' }}>Entregada</option>
                        <option value="anulada" {{ $status == 'anulada' ? 'selected' : '' }}>Anulada</option>
                    </select>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                    <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                    <a href="{{ route('sales.dispatch-guides.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm text-surface-600 hover:bg-surface-50">Limpiar</a>
                </form>
            </div>

            <x-table :headers="[
                ['label' => 'N° Guía'],
                ['label' => 'Comprobante'],
                ['label' => 'Destinatario'],
                ['label' => 'Fecha'],
                ['label' => 'Motivo'],
                ['label' => 'Destino'],
                ['label' => 'Estado'],
                ['label' => 'Acciones', 'class' => 'w-28'],
            ]">
                @forelse($guides as $guide)
                    <tr class="hover:bg-surface-50/50 transition-colors group">
                        <td class="px-4 py-3.5 font-semibold text-primary-600 text-sm">{{ $guide->series }}-{{ str_pad($guide->number, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-3.5 text-surface-500 text-sm">
                            @if($guide->invoice)
                                {{ $guide->invoice->series }}-{{ str_pad($guide->invoice->number, 5, '0', STR_PAD_LEFT) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-surface-700 text-sm">{{ $guide->contact->name }}</td>
                        <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $guide->issue_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3.5 text-surface-600 text-sm">
                            @php
                                $reasons = [
                                    '01' => 'Venta', '02' => 'Compra', '04' => 'Traslado', '08' => 'Importación', '09' => 'Exportación', '13' => 'Otros'
                                ];
                            @endphp
                            {{ $reasons[$guide->reason_code] ?? $guide->reason_code }}
                        </td>
                        <td class="px-4 py-3.5 text-surface-500 text-sm">
                            <span class="inline-flex items-center gap-1">
                                <x-icon name="map-pin" class="w-3.5 h-3.5 text-surface-400" />
                                {{ $guide->destination_ubigeo ? $guide->destination_ubigeo . ' - ' : '' }}{{ Str::limit($guide->destination_address, 20) }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5">
                            <x-badge 
                                :text="ucfirst($guide->status)" 
                                :variant="$guide->status === 'accepted' ? 'success' : ($guide->status === 'pending' ? 'warning' : 'danger')" 
                            />
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('sales.dispatch-guides.show', $guide) }}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500" title="Ver">
                                    <x-icon name="eye" class="w-4 h-4" />
                                </a>
                                <button type="button" 
                                    @click="deleteUrl = '{{ route('sales.dispatch-guides.destroy', $guide) }}'; $dispatch('open-modal-delete-confirm')" 
                                    class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500" 
                                    title="Eliminar">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-surface-400 text-sm">No se encontraron guías de remisión.</td>
                    </tr>
                @endforelse
            </x-table>

            @if($guides instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <x-pagination :paginator="$guides" />
            @endif
        </x-card>
    </div>
@endsection
