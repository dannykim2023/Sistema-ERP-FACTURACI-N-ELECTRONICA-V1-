@extends('layouts.app')
@section('title', 'Facturas de Compra')
@section('page-header')
    <x-page-header title="Facturas de Compra" description="Gestiona facturas de proveedores">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('purchases.purchase-invoices.create') }}">Nueva Compra</x-btn>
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
        <x-widget title="Total Facturas" :value="$counts['total']" icon="document-text" color="primary" />
        <x-widget title="Pagadas" :value="$counts['pagadas']" icon="check-circle" color="success" />
        <x-widget title="Pendientes" :value="$counts['pendientes']" icon="clock" color="warning" />
        <x-widget title="Anuladas" :value="$counts['anuladas']" icon="x-circle" color="danger" />
    </div>

    <div x-data="{ deleteUrl: '' }" @confirm-delete.window="if(deleteUrl) { $refs.deleteForm.action = deleteUrl; $refs.deleteForm.submit(); }">
        <form x-ref="deleteForm" method="POST" style="display: none;">
            @csrf @method('DELETE')
        </form>

        <x-card :padding="false">
            <div class="p-4 border-b border-surface-100">
                <form method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1 max-w-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <input type="text" name="search" placeholder="Buscar por número o proveedor..." value="{{ $search }}" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    </div>
                    <select name="status" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                        <option value="">Estado: Todos</option>
                        <option value="pendiente" {{ $status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="pagada" {{ $status == 'pagada' ? 'selected' : '' }}>Pagada</option>
                        <option value="anulada" {{ $status == 'anulada' ? 'selected' : '' }}>Anulada</option>
                    </select>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                    <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                    <a href="{{ route('purchases.purchase-invoices.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm text-surface-600 hover:bg-surface-50">Limpiar</a>
                </form>
            </div>

            <x-table :headers="[
                ['label' => 'Número'],
                ['label' => 'Proveedor'],
                ['label' => 'Fecha'],
                ['label' => 'Vencimiento'],
                ['label' => 'Total', 'class' => 'text-right'],
                ['label' => 'Pagado', 'class' => 'text-right'],
                ['label' => 'Por Pagar', 'class' => 'text-right'],
                ['label' => 'Estado'],
                ['label' => 'Acciones', 'class' => 'w-28']
            ]">
                @forelse($invoices as $invoice)
                    <tr class="hover:bg-surface-50/50 transition-colors group">
                        <td class="px-4 py-3.5 font-semibold text-primary-600 text-sm">{{ $invoice->number }}</td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="text-surface-700 font-medium text-sm">{{ $invoice->contact->name }}</span>
                                <span class="text-xs text-surface-400 font-mono">{{ $invoice->contact->document_number }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $invoice->issue_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $invoice->due_date ? $invoice->due_date->format('d/m/Y') : '-' }}</td>
                        <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ {{ number_format($invoice->total_amount, 2) }}</td>
                        <td class="px-4 py-3.5 text-right text-success-600">S/ {{ number_format($invoice->payments->sum('amount'), 2) }}</td>
                        <td class="px-4 py-3.5 text-right font-semibold text-surface-800">S/ {{ number_format($invoice->total_amount - $invoice->payments->sum('amount'), 2) }}</td>
                        <td class="px-4 py-3.5">
                            @php
                                $colors = ['pendiente' => 'warning', 'pagada' => 'success', 'anulada' => 'danger'];
                            @endphp
                            <x-badge :text="ucfirst($invoice->status)" :color="$colors[$invoice->status] ?? 'default'" />
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('purchases.purchase-invoices.show', $invoice) }}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500" title="Ver">
                                    <x-icon name="eye" class="w-4 h-4" />
                                </a>
                                <a href="{{ route('purchases.purchase-invoices.edit', $invoice) }}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500" title="Editar">
                                    <x-icon name="pencil" class="w-4 h-4" />
                                </a>
                                <button type="button" 
                                    @click="deleteUrl = '{{ route('purchases.purchase-invoices.destroy', $invoice) }}'; $dispatch('open-modal-delete-confirm')" 
                                    class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500" 
                                    title="Eliminar">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-surface-400 text-sm">No se encontraron facturas de compra.</td>
                    </tr>
                @endforelse
            </x-table>

            @if($invoices instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <x-pagination :paginator="$invoices" />
            @endif
        </x-card>
    </div>
@endsection
