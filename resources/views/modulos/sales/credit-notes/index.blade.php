@extends('layouts.app')
@section('title', 'Notas de Crédito')
@section('page-header')
    <x-page-header title="Notas de Crédito" description="Gestiona las notas de crédito vinculadas a comprobantes emitidos">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.credit-notes.create') }}">Nueva Nota de Crédito</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Notas" :value="$counts['total']" icon="arrow-uturn-left" color="primary" />
        <x-widget title="Aceptadas" :value="$counts['accepted']" icon="check-circle" color="success" />
        <x-widget title="Pendientes" :value="$counts['pending']" icon="clock" color="warning" />
        <x-widget title="Monto Total" :value="'S/ ' . number_format($counts['total_amount'], 2)" icon="currency-dollar" color="info" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por número o cliente..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                @if($search || $dateFrom || $dateTo)
                    <a href="{{ route('sales.credit-notes.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm text-surface-600 hover:bg-surface-50">Limpiar</a>
                @endif
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'N° Nota'],
            ['label' => 'Comprobante Origen'],
            ['label' => 'Cliente'],
            ['label' => 'Fecha'],
            ['label' => 'Motivo'],
            ['label' => 'Total', 'class' => 'text-right'],
            ['label' => 'SUNAT'],
            ['label' => 'Acciones', 'class' => 'w-28'],
        ]">
            @forelse($notes as $note)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5 font-semibold text-primary-600 text-sm">{{ $note->series }}-{{ str_pad($note->number, 8, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm font-medium">
                        {{ $note->invoice->series }}-{{ str_pad($note->invoice->number, 8, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="px-4 py-3.5 text-surface-700 text-sm">{{ $note->invoice->contact->name }}</td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $note->issue_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm">
                        @php
                            $reasons = ['01' => 'Anulación', '02' => 'Anulación RUC', '03' => 'Corrección', '04' => 'Desc. Global', '05' => 'Desc. Ítem', '06' => 'Devolución Total', '07' => 'Dev. Ítem', '08' => 'Bonificación', '09' => 'Disminución Valor', '10' => 'Otros'];
                        @endphp
                        {{ $reasons[$note->reason_code] ?? 'Otro' }}
                    </td>
                    <td class="px-4 py-3.5 text-right font-bold text-surface-800">S/ {{ number_format($note->total_amount, 2) }}</td>
                    <td class="px-4 py-3.5">
                        <x-badge 
                            :text="ucfirst($note->status)" 
                            :variant="$note->status === 'accepted' ? 'success' : ($note->status === 'pending' ? 'warning' : 'danger')" 
                        />
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1 transition-opacity">
                            <a href="{{ route('sales.credit-notes.show', $note) }}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500" title="Ver">
                                <x-icon name="eye" class="w-4 h-4" />
                            </a>
                            <form action="{{ route('sales.credit-notes.destroy', $note) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500" title="Eliminar" onclick="return confirm('¿Seguro?')">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-surface-400 text-sm">No se encontraron notas de crédito.</td>
                </tr>
            @endforelse
        </x-table>

        @if($notes instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <x-pagination :paginator="$notes" />
        @endif
    </x-card>
@endsection

