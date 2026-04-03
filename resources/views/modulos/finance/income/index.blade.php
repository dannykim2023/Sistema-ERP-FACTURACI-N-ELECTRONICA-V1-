@extends('layouts.app')

@section('title', 'Ingresos')

@section('page-header')
    <x-page-header title="Ingresos" description="Registra y gestiona los ingresos del negocio">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-income')">Nuevo Ingreso</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$search = $search ?? '';
$type = $type ?? '';
$period = $period ?? 'month';
$status = $status ?? '';
@endphp

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <x-widget title="Ingresos del Día" :value="'S/ ' . number_format($counts['today'], 2)" icon="arrow-down" color="success" />
        <x-widget title="Ingresos de la Semana" :value="'S/ ' . number_format($counts['week'], 2)" icon="calendar" color="primary" />
        <x-widget title="Ingresos del Mes" :value="'S/ ' . number_format($counts['month'], 2)" icon="chart" color="success" />
        <x-widget title="Pendiente de Cobro" :value="'S/ ' . number_format($counts['pending'], 2)" icon="clock" color="warning" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar ingresos..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm">
                </div>
                <select name="type" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="">Todos los tipos</option>
                    <option value="invoice" {{ $type === 'invoice' ? 'selected' : '' }}>Venta</option>
                    <option value="receipt" {{ $type === 'receipt' ? 'selected' : '' }}>Cobro</option>
                </select>
                <select name="period" class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Este mes</option>
                    <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hoy</option>
                    <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Esta semana</option>
                </select>
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                @if($search || $type || $period !== 'month')
                    <a href="{{ route('finance.income.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm">Limpiar</a>
                @endif
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'Fecha'],
            ['label' => 'Tipo'],
            ['label' => 'Comprobante'],
            ['label' => 'Cliente'],
            ['label' => 'Estado'],
            ['label' => 'Monto', 'class' => 'text-right']
        ]">
            @forelse($invoices as $invoice)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5 text-surface-600">{{ $invoice->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5"><x-badge :text="$invoice->document_type === 'invoice' ? 'Venta' : 'Cobro'" :color="$invoice->document_type === 'invoice' ? 'primary' : 'success'" /></td>
                    <td class="px-4 py-3.5 text-surface-800">{{ $invoice->series }}-{{ $invoice->correlative }}</td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $invoice->client?->name ?? '-' }}</td>
                    <td class="px-4 py-3.5"><x-badge :text="$invoice->status === 'completed' ? 'Cobrado' : 'Pendiente'" :color="$invoice->status === 'completed' ? 'success' : 'warning'" /></td>
                    <td class="px-4 py-3.5 text-right font-semibold text-green-600">S/ {{ number_format($invoice->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-surface-400">No hay ingresos registrados.</td>
                </tr>
            @endforelse
        </x-table>

        @if($invoices instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <x-pagination :paginator="$invoices" />
        @endif
    </x-card>

    <x-modal id="income" title="Nuevo Ingreso" size="md">
        <form action="{{ route('finance.income.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-surface-700 mb-1.5">Cliente</label>
                    <select name="client_id" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm">
                        <option value="">Seleccionar cliente</option>
                        @foreach(\App\Models\Client::all() as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-input name="total" label="Monto" type="number" step="0.01" min="0.01" placeholder="0.00" required />
                <x-input name="description" label="Descripción" placeholder="Descripción del ingreso" />
            </div>
            <x-slot:footer>
                <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-income')">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" type="submit">Registrar</x-btn>
            </x-slot:footer>
        </form>
    </x-modal>
@endsection
