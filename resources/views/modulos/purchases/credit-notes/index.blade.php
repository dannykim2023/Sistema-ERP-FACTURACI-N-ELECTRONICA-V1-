@extends('layouts.app')
@section('title', 'Notas de Crédito Proveedor')
@section('page-header')
    <x-page-header title="Notas de Crédito Proveedor" description="Gestiona notas de crédito de proveedores">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('purchases.credit-notes.create') }}">Nueva Nota de Crédito</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$search = $search ?? '';
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
@endphp

@section('content')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Notas" value="{{ $creditNotes->total() }}" icon="document-duplicate" color="primary" />
        <x-widget title="Emitidas" value="{{ $creditNotes->count() }}" icon="check-circle" color="success" />
        <x-widget title="Aplicadas" value="0" icon="check" color="info" />
        <x-widget title="Monto Total" value="S/ 0.00" icon="banknotes" color="warning" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    <input type="text" name="search" placeholder="Buscar por número o proveedor..." value="{{ $search }}" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                </div>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                <a href="{{ route('purchases.credit-notes.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm text-surface-600 hover:bg-surface-50">Limpiar</a>
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'Número'],
            ['label' => 'Proveedor'],
            ['label' => 'Factura'],
            ['label' => 'Motivo'],
            ['label' => 'Fecha'],
            ['label' => 'Monto', 'class' => 'text-right'],
            ['label' => 'Acciones', 'class' => 'w-28']
        ]">
            @forelse($creditNotes as $note)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5 font-semibold text-primary-600 text-sm">{{ $note->series }}-{{ str_pad($note->number, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex flex-col">
                            <span class="text-surface-700 font-medium text-sm">{{ $note->contact->name ?? 'N/A' }}</span>
                            <span class="text-xs text-surface-400 font-mono">{{ $note->contact->document_number ?? '' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm">
                        @if($note->purchaseInvoice)
                            <a href="{{ route('purchases.purchase-invoices.show', $note->purchaseInvoice) }}" class="text-primary-600 hover:underline">
                                {{ $note->purchaseInvoice->serie ?? 'F001' }}-{{ str_pad($note->purchaseInvoice->number, 8, '0', STR_PAD_LEFT) }}
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm">{{ $note->reason_description ?? 'Devolución/Anulación' }}</td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $note->issue_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5 text-right font-semibold text-red-600">-S/ {{ number_format($note->total_amount, 2) }}</td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1" x-data="{ 
                                deleteItem() {
                                    $dispatch('open-modal-delete-confirm');
                                    window.addEventListener('confirm-delete', () => {
                                        fetch('{{ route('purchases.credit-notes.destroy', $note) }}', {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Content-Type': 'application/json',
                                                'Accept': 'application/json'
                                            },
                                            body: JSON.stringify({ _method: 'DELETE' })
                                        }).then(res => {
                                            if(res.ok) window.location.reload();
                                        });
                                    }, { once: true });
                                }
                            }">
                            <a href="{{ route('purchases.credit-notes.show', $note) }}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500" title="Ver Detalle">
                                <x-icon name="eye" class="w-4 h-4" />
                            </a>
                            @if($note->status === 'accepted')
                                <button @click="deleteItem()" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500" title="Anular">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-surface-400 text-sm">No se encontraron notas de crédito.</td>
                </tr>
            @endforelse
        </x-table>

        @if($creditNotes instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <x-pagination :paginator="$creditNotes" />
        @endif
    </x-card>
@endsection
