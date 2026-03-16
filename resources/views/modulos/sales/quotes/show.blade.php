@extends('layouts.app')
@section('title', 'Cotización ' . $quotation->number)

@section('page-header')
    <x-page-header :title="'Cotización ' . $quotation->number" :description="'Detalles de la cotización enviada a ' . $quotation->contact->name">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-uturn-left" href="{{ route('sales.quotations.index') }}">Volver</x-btn>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">PDF</x-btn>
            <x-btn variant="outline" size="sm" icon="paper-airplane" href="#">Enviar</x-btn>
            <form action="{{ route('sales.quotations.convert', $quotation) }}" method="POST" class="inline">
                @csrf
                <x-btn variant="primary" size="sm" icon="document-check" type="submit">Convertir a Factura</x-btn>
            </form>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Detalle Principal --}}
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <div class="flex justify-between items-start mb-8 pb-6 border-b border-surface-100">
                    <div class="flex gap-4">
                        <div class="w-16 h-16 bg-primary-600 rounded-xl flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-primary-500/20">AD</div>
                        <div>
                            <h2 class="font-bold text-surface-800 text-xl">AGENCIA DN</h2>
                            <p class="text-sm text-surface-500">RUC: 10733588121</p>
                            <p class="text-xs text-surface-400">Lima, Perú</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <x-badge :text="ucfirst($quotation->status)" :color="[
                            'pendiente' => 'warning',
                            'enviada' => 'info',
                            'aceptada' => 'success',
                            'rechazada' => 'danger',
                            'vencida' => 'default',
                        ][$quotation->status] ?? 'default'" class="mb-2" />
                        <h1 class="text-2xl font-black text-surface-800 tracking-tight">{{ $quotation->number }}</h1>
                        <p class="text-xs text-surface-400 font-medium">COTIZACIÓN DE VENTA</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Cliente</p>
                        <p class="font-bold text-surface-800 text-sm">{{ $quotation->contact->name }}</p>
                        <p class="text-xs text-surface-500">{{ $quotation->contact->document_type }}: {{ $quotation->contact->document_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Fecha Emisión</p>
                        <p class="font-bold text-surface-800 text-sm">{{ $quotation->date->format('d M, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Vencimiento</p>
                        <p class="font-bold text-surface-800 text-sm">{{ $quotation->valid_until->format('d M, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-1">Vendedor</p>
                        <p class="font-bold text-surface-800 text-sm">Lorenzo Daniel</p>
                    </div>
                </div>

                <x-table :headers="[
                    ['label' => 'Item / Descripción'],
                    ['label' => 'Cant.', 'class' => 'text-center'],
                    ['label' => 'Prec. Unit', 'class' => 'text-right'],
                    ['label' => 'Total', 'class' => 'text-right'],
                ]">
                    @foreach($quotation->items as $item)
                        <tr>
                            <td class="p-4">
                                <p class="font-bold text-surface-800 text-sm">{{ $item->product->name }}</p>
                                <p class="text-xs text-surface-400">SKU: {{ $item->product->sku }}</p>
                            </td>
                            <td class="p-4 text-center font-semibold text-surface-600 text-sm">{{ $item->quantity }}</td>
                            <td class="p-4 text-right text-surface-600 text-sm">S/ {{ number_format($item->unit_price, 2) }}</td>
                            <td class="p-4 text-right font-bold text-surface-800 text-sm text-primary-600">S/ {{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </x-table>

                <div class="flex justify-end mt-6">
                    <div class="w-full md:w-64 space-y-2">
                        <div class="flex justify-between text-sm py-1 border-b border-surface-50">
                            <span class="text-surface-500">Subtotal</span>
                            <span class="text-surface-800 font-medium">S/ {{ number_format($quotation->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm py-1 border-b border-surface-50">
                            <span class="text-surface-500">IGV (18%)</span>
                            <span class="text-surface-800 font-medium">S/ {{ number_format($quotation->tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between py-2 items-center bg-primary-50 px-3 rounded-lg mt-2">
                            <span class="font-bold text-primary-700">Total</span>
                            <span class="text-2xl font-black text-primary-600 tracking-tighter">S/ {{ number_format($quotation->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </x-card>

            @if($quotation->notes)
            <x-card title="Observaciones">
                <p class="text-sm text-surface-600 italic">"{{ $quotation->notes }}"</p>
            </x-card>
            @endif
        </div>

        {{-- Sidebar Información / Estado --}}
        <div class="space-y-6">
            <x-card title="Gestión de Estados">
                <div class="space-y-4">
                    <form action="{{ route('sales.quotations.update', $quotation) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <label class="block text-xs font-semibold text-surface-400 uppercase mb-2">Cambiar estado a:</label>
                        <select name="status" onchange="this.form.submit()" class="w-full rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                            <option value="pendiente" {{ $quotation->status === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="enviada" {{ $quotation->status === 'enviada' ? 'selected' : '' }}>Enviada</option>
                            <option value="aceptada" {{ $quotation->status === 'aceptada' ? 'selected' : '' }}>Aceptada</option>
                            <option value="rechazada" {{ $quotation->status === 'rechazada' ? 'selected' : '' }}>Rechazada</option>
                            <option value="vencida" {{ $quotation->status === 'vencida' ? 'selected' : '' }}>Vencida</option>
                        </select>
                    </form>

                    <div class="p-4 bg-surface-50 rounded-xl border border-surface-100">
                        <div class="flex gap-3 mb-3">
                            <div class="w-2 h-2 rounded-full bg-success-500 mt-1.5 animate-pulse"></div>
                            <div>
                                <p class="text-sm font-bold text-surface-800">Próximos Pasos</p>
                                <p class="text-xs text-surface-500">Si el cliente acepta esta cotización, puedes convertirla en una factura con un solo clic.</p>
                            </div>
                        </div>
                        <form action="{{ route('sales.quotations.convert', $quotation) }}" method="POST">
                            @csrf
                            <x-btn variant="primary" size="sm" class="w-full" icon="document-check" type="submit">Facturar Ahora</x-btn>
                        </form>
                    </div>
                </div>
            </x-card>

            <x-card title="Historial / Actividad">
                <div class="space-y-4">
                    <div class="flex gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 font-bold text-xs flex-shrink-0">JS</div>
                        <div>
                            <p class="text-sm font-bold text-surface-800">Cotización Creada</p>
                            <p class="text-xs text-surface-500">{{ $quotation->created_at->format('d/m/Y h:i A') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="w-8 h-8 rounded-full bg-surface-100 flex items-center justify-center text-surface-500 font-bold text-xs flex-shrink-0">
                            <x-icon name="paper-airplane" class="w-4 h-4" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-surface-400 italic">No ha sido enviada por email</p>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
@endsection
