@extends('layouts.app')
@section('title', 'Pagos Recibidos')

@section('page-header')
    <x-page-header title="Pagos Recibidos" description="Listado de ingresos y cobros a clientes">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.received-payments.create') }}">
                Nuevo Pago
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    @php
        $methodLabels = [
            'transferencia' => 'Transferencia',
            'efectivo' => 'Efectivo',
            'yape_plin' => 'Yape/Plin',
            'plin' => 'Plin',
            'yape' => 'Yape',
            'tarjeta' => 'Tarjeta'
        ];
    @endphp

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <x-widget title="Total Recaudado" value="S/ {{ number_format(\App\Models\Payment::where('payment_type', 'customer')->sum('amount'), 2) }}" icon="banknotes" color="success" />
        <x-widget title="Recaudación del Mes" value="S/ {{ number_format(\App\Models\Payment::where('payment_type', 'customer')->whereMonth('payment_date', now()->month)->sum('amount'), 2) }}" icon="calendar" color="primary" />
        <x-widget title="Facturas por Cobrar" value="{{ \App\Models\Invoice::where('status', 'emitida')->whereDoesntHave('payments')->count() }}" icon="document-text" color="warning" />
        <x-widget title="Notas Venta por Cobrar" value="{{ \App\Models\SalesNote::where('status', 'emitida')->whereDoesntHave('payments')->count() }}" icon="clipboard-document-list" color="danger" />
    </div>

    <x-card :padding="false">
        <div class="px-6 py-4 border-b border-surface-100 flex items-center justify-between">
            <h3 class="font-bold text-surface-800 tracking-tight">Registro de Ingresos</h3>
            <div class="flex gap-2">
                <form action="{{ route('sales.received-payments.index') }}" method="GET" class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-surface-400">
                        <x-icon name="magnifying-glass" class="w-4 h-4" />
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por cliente o N°..." 
                        class="pl-9 pr-4 py-2 bg-surface-50 border-transparent focus:bg-white focus:ring-primary-500/30 focus:border-primary-400 rounded-lg text-sm w-64 transition-all">
                </form>
            </div>
        </div>

        <x-table :headers="[
            ['label' => 'Fecha de Cobro'],
            ['label' => 'Cliente / Concepto'],
            ['label' => 'Método'],
            ['label' => 'Referencia'],
            ['label' => 'Monto Recibido', 'class' => 'text-right'],
            ['label' => 'Acciones', 'class' => 'w-24'],
        ]">
            @foreach($payments as $payment)
                <tr class="group hover:bg-surface-50/50 transition-colors">
                    <td class="px-4 py-3.5 text-sm font-medium text-surface-600">
                        {{ is_string($payment->payment_date) ? \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') : $payment->payment_date->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-bold text-surface-900">{{ $payment->contact->name }}</div>
                        @if($payment->payable)
                            <div class="text-[11px] font-bold text-primary-600 flex items-center gap-1 mt-0.5">
                                <x-icon name="document-text" class="w-3 h-3" />
                                {{ ucfirst($payment->payable->type) }} {{ $payment->payable->series }}-{{ $payment->payable->number }}
                            </div>
                        @else
                            <div class="text-[11px] font-semibold text-warning-600 italic mt-0.5">Anticipo / Pago General</div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <x-badge variant="outline" size="sm" class="font-bold">
                            {{ $methodLabels[$payment->payment_method] ?? ucfirst($payment->payment_method) }}
                        </x-badge>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-surface-500 font-mono font-bold">{{ $payment->transaction_number ?: '---' }}</td>
                    <td class="px-4 py-3.5 text-right">
                        <span class="font-black text-primary-700 text-lg">S/ {{ number_format($payment->amount, 2) }}</span>
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-end gap-1 transition-opacity"
                            x-data="{ 
                                deletePayment() {
                                    $dispatch('open-modal-delete-confirm');
                                    window.addEventListener('confirm-delete', () => {
                                        fetch('{{ route('sales.received-payments.destroy', $payment) }}', {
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
                            <a href="{{ route('sales.received-payments.show', $payment) }}" title="Ver Detalle" class="p-1.5 rounded-lg hover:bg-primary-100 text-surface-400 hover:text-primary-600 transition-all">
                                <x-icon name="eye" class="w-4 h-4" />
                            </a>
                            <a href="{{ route('sales.received-payments.edit', $payment) }}" title="Editar" class="p-1.5 rounded-lg hover:bg-blue-100 text-surface-400 hover:text-blue-600 transition-all">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </a>
                            <button @click="deletePayment()" title="Eliminar" class="p-1.5 rounded-lg hover:bg-red-100 text-surface-400 hover:text-red-600 transition-all">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach

            @if($payments->isEmpty())
                <tr>
                    <td colspan="6" class="px-4 py-16 text-center">
                        <div class="flex flex-col items-center justify-center opacity-40">
                            <x-icon name="banknotes" class="w-12 h-12 mb-3" />
                            <p class="text-surface-500 font-medium">No se encontraron pagos registrados.</p>
                        </div>
                    </td>
                </tr>
            @endif
        </x-table>

        <x-pagination :paginator="$payments" />
    </x-card>
@endsection

