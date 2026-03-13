@extends('layouts.app')

@section('title', 'Comprobantes')

@section('page-header')
    <x-page-header title="Comprobantes" description="Gestiona tus facturas y boletas">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="download" href="#">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.invoices.create') }}">Nuevo Comprobante</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Comprobantes" value="0" icon="document-text" color="primary" />
        <x-widget title="Emitidas" value="0" icon="check-circle" color="success" />
        <x-widget title="Pagadas" value="0" icon="banknotes" color="info" />
        <x-widget title="Anuladas" value="0" icon="x-circle" color="danger" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <form method="GET" class="flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[200px] max-w-md">
                    <label class="block text-xs font-medium text-surface-500 mb-1">Buscar</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Número o cliente..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-surface-500 mb-1">Tipo</label>
                    <select name="document_type" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white cursor-pointer">
                        <option value="">Todos</option>
                        <option value="factura">Factura</option>
                        <option value="boleta">Boleta</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-surface-500 mb-1">Estado</label>
                    <select name="status" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white cursor-pointer">
                        <option value="">Todos</option>
                        <option value="emitida">Emitida</option>
                        <option value="pagada">Pagada</option>
                        <option value="anulada">Anulada</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-surface-500 mb-1">Fecha</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-lg border border-surface-200 text-sm px-3 py-2">
                </div>

                <button type="submit" class="px-4 py-2 bg-primary-500 text-white text-sm font-medium rounded-lg hover:bg-primary-600">
                    Buscar
                </button>
                <a href="{{ route('sales.invoices.index') }}" class="px-4 py-2 bg-surface-100 text-surface-600 text-sm font-medium rounded-lg hover:bg-surface-200">
                    Limpiar
                </a>
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'Comprobante'],
            ['label' => 'Cliente'],
            ['label' => 'Fecha'],
            ['label' => 'Estado'],
            ['label' => 'SUNAT'],
            ['label' => 'Total', 'class' => 'text-right'],
            ['label' => '', 'class' => 'w-32']
        ]">
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-surface-400">
                    <svg class="w-12 h-12 mx-auto mb-2 text-surface-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p>No hay comprobantes registrados</p>
                    <a href="{{ route('sales.invoices.create') }}" class="text-primary-500 hover:text-primary-600 text-sm font-medium">Crear nuevo comprobante</a>
                </td>
            </tr>
        </x-table>
    </x-card>
@endsection
