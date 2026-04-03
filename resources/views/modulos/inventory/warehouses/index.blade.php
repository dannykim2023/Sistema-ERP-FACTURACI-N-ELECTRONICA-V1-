@extends('layouts.app')

@section('title', 'Almacenes')

@section('page-header')
    <x-page-header title="Gestión de Almacenes" description="Controla tus puntos de inventario y centros de distribución">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-warehouse')">Nuevo Almacén</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<div x-data="warehouseModule()" 
     x-on:open-modal-warehouse.window="initForm($event.detail)"
     x-on:confirm-delete.window="deleteWarehouse()">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <x-widget title="Total Almacenes" :value="$counts['total']" icon="building-office" color="primary" />
        <x-widget title="Activos" :value="$counts['active']" icon="check-circle" color="success" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100 flex items-center justify-between">
            <div class="relative max-w-sm w-full">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" x-model="search" @keyup.enter="performSearch()" placeholder="Buscar por nombre..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
        </div>

        <x-table :headers="[
            ['label' => 'Almacén'],
            ['label' => 'Dirección'],
            ['label' => 'Responsable'],
            ['label' => 'Estado'],
            ['label' => 'Acciones', 'class' => 'w-24 text-right']
        ]" :paginator="$warehouses">
            @forelse($warehouses as $w)
                <tr class="hover:bg-surface-50/50 group transition-colors">
                    <td class="px-4 py-3.5 font-bold text-surface-800">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center border border-primary-100">
                                <x-icon name="building-office-2" class="w-5 h-5" />
                            </div>
                            <div>
                                <p class="text-sm font-bold text-surface-900 leading-tight">{{ $w->name }}</p>
                                <p class="text-[10px] text-surface-400 uppercase font-semibold">Cód: #{{ $w->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm italic">{{ $w->address ?? 'No especificada' }}</td>
                    <td class="px-4 py-3.5 text-surface-600 text-sm">{{ $w->responsable ?? '-' }}</td>
                    <td class="px-4 py-3.5">
                        <x-badge :text="$w->state ? 'Activo' : 'Inactivo'" :color="$w->state ? 'success' : 'danger'" />
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1 transition-opacity">
                            <button @click="$dispatch('open-modal-warehouse', { warehouse: {{ json_encode($w) }} })" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-primary-600 transition-colors" title="Editar">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </button>
                            <button @click="confirmDelete({{ $w->id }})" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors" title="Eliminar">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-12 text-center text-surface-400 italic">No hay almacenes configurados.</td>
                </tr>
            @endforelse
        </x-table>
    </x-card>

    <x-modal id="warehouse" title="Gestión de Almacén" size="md">
        <form @submit.prevent="submitForm">
            <div class="space-y-4">
                <x-input x-model="form.name" label="Nombre del Almacén" placeholder="Ej: Hub Logístico Norte" required />
                <x-input x-model="form.address" label="Dirección Física" placeholder="Av. Principal 123,..." />
                <x-input x-model="form.responsable" label="Nombre del Responsable" placeholder="Ej: Juan Pérez" />
                
                <div>
                    <label class="block text-sm font-semibold text-surface-700 mb-1.5">Observaciones</label>
                    <textarea x-model="form.observation" rows="2" placeholder="Notas sobre el almacenamiento o acceso..." class="w-full rounded-lg border border-surface-200 px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-all"></textarea>
                </div>

                <div class="flex items-center gap-3 p-3 bg-surface-50 rounded-lg border border-surface-100">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" x-model="form.state" class="sr-only peer">
                        <div class="w-11 h-6 bg-surface-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-500"></div>
                        <span class="ml-3 text-sm font-medium text-surface-700">Estado Operativo</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-surface-100">
                <x-btn variant="outline" size="sm" type="button" @click="$dispatch('close-modal-warehouse')">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" type="submit" x-bind:disabled="loading" x-bind:loading="loading">
                    <span x-text="editMode ? 'Actualizar Almacén' : 'Crear Almacén'"></span>
                </x-btn>
            </div>
        </form>
    </x-modal>
</div>

@push('scripts')
<script>
function warehouseModule() {
    return {
        search: '{{ $search ?? '' }}',
        editMode: false,
        loading: false,
        deleteId: null,
        form: { id: '', name: '', address: '', responsable: '', observation: '', state: true },
        performSearch() {
            const url = new URL(window.location.href);
            if (this.search) url.searchParams.set('search', this.search);
            else url.searchParams.delete('search');
            window.location.href = url.toString();
        },
        initForm(detail) {
            if (detail && detail.warehouse) {
                const w = detail.warehouse;
                this.editMode = true;
                this.form = { id: w.id, name: w.name, address: w.address || '', responsable: w.responsable || '', observation: w.observation || '', state: w.state == 1 };
            } else {
                this.editMode = false;
                this.form = { id: '', name: '', address: '', responsable: '', observation: '', state: true };
            }
        },
        confirmDelete(id) {
            this.deleteId = id;
            this.$dispatch('open-modal-delete-confirm');
        },
        async deleteWarehouse() {
            if (!this.deleteId) return;
            try {
                const response = await fetch(`{{ url('warehouses') }}/${this.deleteId}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                if (response.ok) window.location.reload();
            } catch (e) { console.error(e); }
        },
        async submitForm() {
            if (this.loading) return;
            this.loading = true;
            const url = this.editMode ? `{{ url('warehouses') }}/${this.form.id}` : '{{ route('inventory.warehouses.store') }}';
            const method = this.editMode ? 'PUT' : 'POST';
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({ ...this.form, _method: method })
                });
                if (response.ok) window.location.reload();
                else {
                    const data = await response.json();
                    alert('Error: ' + (data.message || 'Error al guardar'));
                }
            } catch (e) { console.error(e); }
            finally { this.loading = false; }
        }
    }
}
</script>
@endpush
@endsection

