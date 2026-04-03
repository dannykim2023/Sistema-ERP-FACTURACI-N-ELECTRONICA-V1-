@extends('layouts.app')
@section('title', 'Facturas Recurrentes')
@section('page-header')
    <x-page-header title="Facturas Recurrentes" description="Automatiza la emisión periódica de facturas y boletas">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" href="{{ route('sales.recurring.create') }}">
                Nueva Recurrente
            </x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$status = $status ?? '';
$search = $search ?? '';
@endphp

@section('content')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-widget title="Recurrentes Activas" :value="$counts['active']" icon="arrow-path" color="success" />
        <x-widget title="Pausadas" :value="$counts['paused']" icon="pause-circle" color="warning" />
        <x-widget title="Próxima Emisión" value="Mañana" icon="calendar" color="primary" />
        <x-widget title="Total Proyectado" :value="'S/ ' . number_format($counts['monthly_total'], 2)" icon="banknotes" color="info" />
    </div>

    <x-card :padding="false">
        <div class="px-6 py-4 border-b border-surface-100">
            <form method="GET" class="flex items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-surface-400">
                        <x-icon name="magnifying-glass" class="w-4 h-4" />
                    </span>
                    <input type="text" name="search" placeholder="Buscar cliente..." value="{{ $search }}"
                        class="pl-9 pr-4 py-2 bg-surface-50 border-transparent focus:bg-white focus:ring-primary-500/30 focus:border-primary-400 rounded-lg text-sm w-64 transition-all">
                </div>
                <select name="status" class="rounded-lg border border-surface-200 text-sm px-3 py-2 bg-white cursor-pointer">
                    <option value="">Estado: Todos</option>
                    <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Activa</option>
                    <option value="paused" {{ $status == 'paused' ? 'selected' : '' }}>Pausada</option>
                </select>
                <x-btn variant="primary" size="sm" type="submit" icon="magnifying-glass">Buscar</x-btn>
                <a href="{{ route('sales.recurring.index') }}" class="px-3 py-2 rounded-lg border border-surface-200 text-sm text-surface-600 hover:bg-surface-50">Limpiar</a>
            </form>
        </div>

        <x-table :headers="[
            ['label' => 'ID'],
            ['label' => 'Cliente / Contacto'],
            ['label' => 'Frecuencia'],
            ['label' => 'Última Emisión'],
            ['label' => 'Próxima Emisión'],
            ['label' => 'Monto', 'class' => 'text-right'],
            ['label' => 'Estado'],
            ['label' => 'Acciones', 'class' => 'w-48'],
        ]">
            @forelse($recurringInvoices as $rec)
                <tr class="hover:bg-surface-50/50 transition-colors group">
                    <td class="px-4 py-3.5 font-bold text-surface-400 text-xs">#{{ str_pad($rec->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-4 py-3.5">
                        <div class="font-black text-surface-900">{{ $rec->contact->name }}</div>
                        <div class="text-[10px] text-surface-400 uppercase font-bold tracking-wider">{{ $rec->type }}</div>
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-50 text-primary-700 text-[11px] font-black uppercase tracking-tight border border-primary-100">
                            <x-icon name="arrow-path" class="w-3 h-3" />
                            {{ $rec->frequency }}
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm">
                        {{ $rec->last_issue_date ? $rec->last_issue_date->format('d/m/Y') : '---' }}
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="text-sm font-bold text-surface-800">{{ $rec->next_issue_date->format('d/m/Y') }}</div>
                        <div class="text-[10px] text-surface-400">{{ $rec->next_issue_date->diffForHumans() }}</div>
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <span class="font-black text-primary-700 text-lg">S/ {{ number_format($rec->total_amount, 2) }}</span>
                    </td>
                    <td class="px-4 py-3.5">
                        <x-badge :text="strtoupper($rec->status === 'active' ? 'activa' : 'pausada')" 
                                 :variant="$rec->status === 'active' ? 'success' : 'warning'" 
                                 class="font-black text-[10px]" />
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-1"
                            x-data="{ 
                                deleteItem() {
                                    $dispatch('open-modal-delete-confirm');
                                    window.addEventListener('confirm-delete', () => {
                                        fetch('{{ route('sales.recurring.destroy', $rec) }}', {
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
                            <a href="{{ route('sales.recurring.edit', $rec) }}" title="Editar Plantilla" class="p-1.5 rounded-lg hover:bg-blue-100 text-surface-400 hover:text-blue-600 transition-all">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </a>
                            <form action="{{ route('sales.recurring.toggle', $rec) }}" method="POST">
                                @csrf
                                <button type="submit" title="{{ $rec->status === 'paused' ? 'Reactivar' : 'Pausar' }}" class="p-1.5 rounded-lg hover:bg-warning-100 text-surface-400 hover:text-warning-600 transition-all">
                                    <x-icon name="{{ $rec->status === 'paused' ? 'play' : 'pause' }}" class="w-4 h-4" />
                                </button>
                            </form>
                            <button @click="deleteItem()" title="Eliminar" class="p-1.5 rounded-lg hover:bg-red-100 text-surface-400 hover:text-red-600 transition-all">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-20 text-center">
                        <div class="flex flex-col items-center justify-center opacity-30">
                            <x-icon name="arrow-path" class="w-16 h-16 mb-4 animate-spin-slow" />
                            <p class="text-surface-500 font-bold text-lg">No hay facturas recurrentes configuradas</p>
                            <p class="text-surface-400 text-sm mt-1">Automatiza tus cobros mensuales aquí.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-table>

        @if($recurringInvoices instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <x-pagination :paginator="$recurringInvoices" />
        @endif
    </x-card>
@endsection
