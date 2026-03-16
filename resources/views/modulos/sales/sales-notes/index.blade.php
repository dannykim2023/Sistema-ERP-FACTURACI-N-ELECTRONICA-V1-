@extends('layouts.app')
@section('title', 'Notas de Venta')
@section('page-header')
    <x-page-header title="Notas de Venta" description="Gestiona ventas sin comprobante fiscal">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.sales-notes.create') }}">Nueva Nota de Venta</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Notas" value="{{ \App\Models\SalesNote::count() }}" icon="shopping-bag" color="primary" />
        <x-widget title="Emitidas" value="{{ \App\Models\SalesNote::where('status', 'emitida')->count() }}" icon="banknotes" color="success" />
        <x-widget title="Anuladas" value="{{ \App\Models\SalesNote::where('status', 'anulada')->count() }}" icon="x-circle" color="danger" />
        <x-widget title="Convertidas a FC/BV" value="{{ \App\Models\SalesNote::where('status', 'convertida')->count() }}" icon="document-check" color="info" />
    </div>

    <div x-data="{ deleteUrl: '', convertUrl: '' }" @confirm-delete.window="if(deleteUrl) { $refs.deleteForm.action = deleteUrl; $refs.deleteForm.submit(); }">
        <form x-ref="deleteForm" method="POST" style="display: none;">
            @csrf @method('DELETE')
        </form>

        <form x-ref="convertForm" method="POST" style="display: none;">
            @csrf
        </form>

        <x-card :padding="false">
            <div class="p-4 border-b border-surface-100">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1 max-w-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" placeholder="Buscar por número o cliente..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    </div>
                    <select class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                        <option value="">Todos los estados</option>
                        <option>Emitida</option>
                        <option>Convertida</option>
                        <option>Anulada</option>
                    </select>
                </div>
            </div>

            <x-table :headers="[
                ['label' => 'Número'],
                ['label' => 'Cliente'],
                ['label' => 'Fecha'],
                ['label' => 'Total', 'class' => 'text-right'],
                ['label' => 'Estado'],
                ['label' => '', 'class' => 'w-40'],
            ]">
                @forelse($salesNotes as $note)
                    <tr class="hover:bg-surface-50/50 transition-colors group">
                        <td class="px-4 py-3.5 font-semibold text-primary-600 text-sm">{{ $note->series }}-{{ str_pad($note->number, 6, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-3.5 text-surface-700 text-sm">{{ optional($note->contact)->name }}</td>
                        <td class="px-4 py-3.5 text-surface-500 text-sm">{{ \Carbon\Carbon::parse($note->issue_date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3.5 text-right font-bold text-surface-800">S/ {{ number_format($note->total_amount, 2) }}</td>
                        <td class="px-4 py-3.5">
                            <x-badge :text="ucfirst($note->status)" :variant="$note->status === 'emitida' ? 'success' : ($note->status === 'convertida' ? 'info' : 'danger')" />
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('sales.sales-notes.show', $note) }}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500" title="Ver">
                                    <x-icon name="eye" class="w-4 h-4" />
                                </a>
                                @if($note->status !== 'convertida')
                                    <button type="button" @click="$refs.convertForm.action = '{{ route('sales.sales-notes.convert', $note) }}'; $refs.convertForm.submit();" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-green-500" title="Convertir a Factura/Boleta">
                                        <x-icon name="document-check" class="w-4 h-4" />
                                    </button>
                                @endif
                                <button type="button" @click="deleteUrl = '{{ route('sales.sales-notes.destroy', $note) }}'; $dispatch('open-modal-delete-confirm')" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500" title="Eliminar/Anular y Devolver Stock">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-surface-400">No hay notas de venta registradas.</td>
                    </tr>
                @endforelse
            </x-table>

            <div class="p-4 border-t border-surface-100">
                {{ $salesNotes->links() }}
            </div>
        </x-card>
    </div>
@endsection
