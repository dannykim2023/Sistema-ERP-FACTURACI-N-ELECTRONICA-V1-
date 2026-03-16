@extends('layouts.app')
@section('title', 'Detalle de Pago')

@section('page-header')
    <x-page-header title="Detalle de Pago" :description="'Transacción N° ' . ($payment->transaction_number ?: $payment->id)">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-left" href="{{ route('sales.received-payments.index') }}">
                Volver
            </x-btn>
            <x-btn variant="primary" size="sm" icon="printer" onclick="window.print()">
                Imprimir
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            {{-- Información del Pago --}}
            <x-card>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-8 pb-6 border-b border-surface-100">
                        <div>
                            <p class="text-xs font-bold text-surface-400 uppercase tracking-widest mb-1">Estado del Pago</p>
                            <x-badge variant="success" size="lg" class="px-4 py-1.5 font-black">COMPLETADO</x-badge>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-surface-400 uppercase tracking-widest mb-1">Monto Recibido</p>
                            <p class="text-4xl font-black text-primary-600">S/ {{ number_format($payment->amount, 2) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8 mb-8">
                        <div>
                            <p class="text-sm font-semibold text-surface-500 mb-2">Cliente</p>
                            <p class="text-lg font-bold text-surface-900">{{ $payment->contact->name }}</p>
                            <p class="text-sm text-surface-500">{{ $payment->contact->document_type }}: {{ $payment->contact->document_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-surface-500 mb-2">Fecha de Pago</p>
                            <p class="text-lg font-bold text-surface-900">{{ $payment->payment_date->format('d/m/Y') }}</p>
                            <p class="text-sm text-surface-500">{{ $payment->payment_date->diffForHumans() }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <div>
                            <p class="text-sm font-semibold text-surface-500 mb-2">Método de Pago</p>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-primary-100 flex items-center justify-center text-primary-600">
                                    <x-icon name="banknotes" class="w-5 h-5" />
                                </div>
                                <p class="text-lg font-bold text-surface-900 capitalize">
                                    {{ $payment->payment_method === 'yape_plin' ? 'Yape/Plin' : ucfirst($payment->payment_method) }}
                                </p>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-surface-500 mb-2">N° Transacción</p>
                            <p class="text-lg font-mono font-bold text-surface-700">{{ $payment->transaction_number ?: 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </x-card>

            {{-- Notas --}}
            @if($payment->notes)
            <x-card>
                <div class="p-6">
                    <h3 class="text-sm font-bold text-surface-800 uppercase tracking-wider mb-4">Notas Adicionales</h3>
                    <div class="p-4 bg-surface-50 rounded-xl border border-surface-100 italic text-surface-600">
                        {{ $payment->notes }}
                    </div>
                </div>
            </x-card>
            @endif
        </div>

        <div class="space-y-6">
            {{-- Documento Vinculado --}}
            <x-card>
                <div class="p-6">
                    <h3 class="text-sm font-bold text-surface-800 uppercase tracking-wider mb-6 flex items-center gap-2">
                        <x-icon name="link" class="w-4 h-4 text-primary-500" />
                        Documento Aplicado
                    </h3>

                    @if($payment->payable)
                        <div class="p-4 rounded-2xl bg-primary-50/50 border border-primary-100 relative overflow-hidden group">
                            <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-4">
                                <x-icon name="document-text" class="w-24 h-24" />
                            </div>
                            
                            <p class="text-xs font-bold text-primary-600 uppercase mb-2">{{ ucfirst($payment->payable_type === 'App\Models\Invoice' ? 'Factura/Boleta' : 'Documento') }}</p>
                            <p class="text-2xl font-black text-primary-900 mb-1">
                                {{ $payment->payable->series }}-{{ $payment->payable->number }}
                            </p>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-xs text-primary-700 font-medium italic">Referencia vinculada</span>
                                <a href="{{ route('sales.invoices.show', $payment->payable_id) }}" class="text-xs font-bold text-primary-600 hover:text-primary-800 underline decoration-2 underline-offset-4">
                                    Ver Factura
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-warning-50 text-warning-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                <x-icon name="star" class="w-8 h-8" />
                            </div>
                            <p class="font-bold text-surface-900">Pago General / Anticipo</p>
                            <p class="text-xs text-surface-500 mt-1">Este ingreso no está vinculado a una factura específica.</p>
                        </div>
                    @endif
                </div>
            </x-card>

            {{-- Historial / Auditoría --}}
            <x-card>
                <div class="p-6">
                    <h3 class="text-sm font-bold text-surface-800 uppercase tracking-wider mb-4">Registro</h3>
                    <div class="space-y-4">
                        <div class="flex gap-3">
                            <div class="w-2 h-2 rounded-full bg-primary-500 mt-1.5"></div>
                            <div>
                                <p class="text-sm font-bold text-surface-900">Cobro registrado</p>
                                <p class="text-xs text-surface-500">{{ $payment->created_at->format('d/m/Y h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
@endsection
