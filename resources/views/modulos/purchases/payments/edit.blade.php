@extends('layouts.app')
@section('title', 'Editar Pago ' . $supplierPayment->number)

@section('page-header')
    <x-page-header :title="'Editar Pago ' . $supplierPayment->number" description="Modificar datos del pago">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" href="{{ route('purchases.supplier-payments.show', $supplierPayment) }}">Cancelar</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$conceptTypes = [
    'factura' => 'Factura de Proveedor',
    'anticipo' => 'Anticipo a Proveedor',
    'gasto' => 'Gasto General',
    'personal' => 'Pago a Personal',
    'transporte' => 'Servicio de Transporte',
    'alquiler' => 'Alquiler',
    'servicios' => 'Servicios Públicos',
    'otros' => 'Otros',
];
@endphp

@section('content')
    <div class="max-w-2xl mx-auto">
        <x-card>
            <form action="{{ route('purchases.supplier-payments.update', $supplierPayment) }}" method="POST" x-data="editPaymentForm()">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Número de Pago</label>
                            <input type="text" value="{{ $supplierPayment->number }}" readonly class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm bg-surface-100 text-surface-500 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Fecha de Pago <span class="text-danger-500">*</span></label>
                            <input type="date" name="payment_date" value="{{ $supplierPayment->payment_date->format('Y-m-d') }}" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>

                    <div class="border-t border-surface-100 pt-6">
                        <h4 class="text-sm font-medium text-surface-700 mb-4">Datos del Pago</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-surface-700 mb-1.5">Proveedor <span class="text-danger-500">*</span></label>
                                <select name="contact_id" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                    <option value="">Seleccionar proveedor</option>
                                    @foreach($proveedores as $p)
                                        <option value="{{ $p->id }}" {{ $supplierPayment->contact_id == $p->id ? 'selected' : '' }}>
                                            {{ $p->document_number }} - {{ $p->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-surface-700 mb-1.5">Tipo de Concepto <span class="text-danger-500">*</span></label>
                                <select name="concept_type" x-model="concept_type" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                    <option value="">Seleccionar concepto</option>
                                    @foreach($conceptTypes as $key => $label)
                                        <option value="{{ $key }}" {{ $supplierPayment->concept_type == $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Método de Pago <span class="text-danger-500">*</span></label>
                            <select name="payment_method" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="">Seleccionar</option>
                                <option value="transferencia" {{ $supplierPayment->payment_method == 'transferencia' ? 'selected' : '' }}>Transferencia</option>
                                <option value="deposito" {{ $supplierPayment->payment_method == 'deposito' ? 'selected' : '' }}>Depósito</option>
                                <option value="efectivo" {{ $supplierPayment->payment_method == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                                <option value="cheque" {{ $supplierPayment->payment_method == 'cheque' ? 'selected' : '' }}>Cheque</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Monto <span class="text-danger-500">*</span></label>
                            <input type="number" name="amount" value="{{ $supplierPayment->amount }}" step="0.01" min="0.01" required class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Número de Operación</label>
                            <input type="text" name="reference" value="{{ $supplierPayment->transaction_number ?? '' }}" placeholder="N° de operación/transacción" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Notas / Observaciones</label>
                        <textarea name="notes" rows="3" placeholder="Observaciones adicionales..." class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">{{ $supplierPayment->notes ?? '' }}</textarea>
                    </div>
                </div>

                <x-slot:footer>
                    <x-btn variant="outline" size="sm" href="{{ route('purchases.supplier-payments.show', $supplierPayment) }}">Cancelar</x-btn>
                    <x-btn variant="primary" size="sm" type="submit">Actualizar Pago</x-btn>
                </x-slot:footer>
            </form>
        </x-card>
    </div>
@endsection

@push('scripts')
<script>
function editPaymentForm() {
    return {
        concept_type: '{{ $supplierPayment->concept_type }}',
    }
}
</script>
@endpush
