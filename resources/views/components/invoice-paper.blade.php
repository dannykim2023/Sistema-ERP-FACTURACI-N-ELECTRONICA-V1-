@props([
    'company' => [
        'name' => 'EMPRESA DEMO',
        'ruc' => '20123456789',
        'address' => '',
        'email' => '',
    ],
    'documentType' => 'FACTURA',
    'documentNumber' => '0001',
    'items' => [],
    'subtotal' => 0,
    'discount' => 0,
    'tax' => 0,
    'total' => 0,
])

@php
    $sysCompany = \App\Models\Company::first();
    
    $companyName = $sysCompany->name ?? $company['name'] ?? 'EMPRESA DEMO';
    $companyRuc = $sysCompany->document_number ?? $company['ruc'] ?? '20123456789';
    $companyAddress = $sysCompany->address ?? $company['address'] ?? '';
    $companyEmail = $sysCompany->email ?? $company['email'] ?? '';
    $companyPhone = $sysCompany->phone ?? '';
    $companyLogo = $sysCompany->logo_path ?? null;
@endphp

<div class="bg-white border border-surface-200 rounded-lg shadow-sm overflow-hidden" {{ $attributes }}>
    <div class="bg-surface-50 px-4 py-2 border-b border-surface-200 flex justify-between items-center">
        <span class="text-xs font-bold text-surface-500 uppercase tracking-wide">{{ $documentType }} ELECTRÓNICA</span>
        <span class="text-xs text-surface-400">N° {{ str_pad($documentNumber, 8, '0', STR_PAD_LEFT) }}</span>
    </div>

    <div class="p-4 space-y-4">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div class="flex items-center gap-4">
                @if ($companyLogo)
                    <img src="{{ asset('storage/' . $companyLogo) }}" alt="Logo" class="w-16 h-16 object-contain rounded-lg border border-surface-100 p-1">
                @endif
                <div>
                    <p class="text-xs text-surface-400 uppercase tracking-widest mb-1">Emisor</p>
                    <p class="font-black text-lg text-surface-800 leading-none mb-1">{{ $companyName }}</p>
                    <p class="text-surface-500 text-sm font-medium">RUC: <span class="text-surface-700">{{ $companyRuc }}</span></p>
                    @if($companyAddress)
                        <p class="text-[10px] text-surface-400 mt-1 uppercase leading-tight max-w-[200px]">{{ $companyAddress }}</p>
                    @endif
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs text-surface-400 uppercase">Fecha</p>
                <p class="text-surface-700">{{ date('d/m/Y') }}</p>
            </div>
        </div>

        <div class="border-t border-surface-100 pt-4">
            <p class="text-xs text-surface-400 uppercase mb-1">Cliente</p>
            <div id="invoice-client" class="text-sm">
                <p class="font-medium text-surface-800" id="client-name">Seleccione un cliente</p>
                <p class="text-surface-500" id="client-doc">--</p>
            </div>
        </div>

        <div class="border-t border-surface-100 pt-4">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-surface-500 border-b border-surface-200">
                        <th class="text-left py-2 font-medium">Ítem</th>
                        <th class="text-center py-2 font-medium w-16">Cant.</th>
                        <th class="text-right py-2 font-medium w-20">Precio</th>
                        <th class="text-right py-2 font-medium w-16">Desc</th>
                        <th class="text-right py-2 font-medium w-24">Total</th>
                    </tr>
                </thead>
                <tbody id="invoice-items" class="divide-y divide-surface-50">
                    @forelse($items as $item)
                        <tr>
                            <td class="py-2">
                                <p class="text-surface-800">{{ $item['name'] ?? 'Producto' }}</p>
                                <p class="text-xs text-surface-400">{{ $item['code'] ?? '' }}</p>
                            </td>
                            <td class="py-2 text-center">{{ $item['qty'] ?? 1 }}</td>
                            <td class="py-2 text-right text-surface-600">S/ {{ number_format($item['price'] ?? 0, 2) }}
                            </td>
                            <td class="py-2 text-right text-surface-400">{{ $item['discount'] ?? 0 }}%</td>
                            <td class="py-2 text-right font-medium text-surface-800">S/
                                {{ number_format(($item['qty'] ?? 1) * ($item['price'] ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-surface-400 text-xs">
                                Sin productos agregados
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-surface-100 pt-4">
            <div class="flex justify-end">
                <div class="w-48 space-y-1.5 text-sm">
                    <div class="flex justify-between text-surface-500">
                        <span>Subtotal</span>
                        <span>S/ {{ number_format($subtotal, 2) }}</span>
                    </div>
                    @if ($discount > 0)
                        <div class="flex justify-between text-surface-500">
                            <span>Descuento</span>
                            <span>-S/ {{ number_format($discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-surface-500">
                        <span>IGV (18%)</span>
                        <span>S/ {{ number_format($tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-surface-200 font-bold text-base">
                        <span class="text-surface-800">Total</span>
                        <span class="text-primary-600">S/ {{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-surface-100 pt-4 text-center">
            <p class="text-[10px] text-surface-400">Representación impresa del comprobante electrónico</p>
        </div>
    </div>
</div>
