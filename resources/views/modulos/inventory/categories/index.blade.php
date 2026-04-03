@extends('layouts.app')

@section('title', 'Categorías')

@section('page-header')
    <x-page-header title="Categorías de Inventario" description="Gestiona las clasificaciones de tus productos">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-category')">Nueva Categoría</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
<div x-data="categoryModule()" 
     x-on:open-modal-category.window="initForm($event.detail)"
     x-on:confirm-delete.window="deleteCategory()">

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-widget title="Total Categorías" :value="$counts['total']" icon="tag" color="primary" />
        <x-widget title="Activas" :value="$counts['active']" icon="check-circle" color="success" />
        <x-widget title="Inactivas" :value="$counts['inactive']" icon="x-circle" color="danger" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100 flex items-center justify-between">
            <div class="relative max-w-sm w-full">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" x-model="search" @keyup.enter="performSearch()" placeholder="Buscar por nombre..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
        </div>

        <x-table :headers="[
            ['label' => 'Categoría'],
            ['label' => 'Descripción'],
            ['label' => 'Estado'],
            ['label' => 'Acciones', 'class' => 'w-24 text-right']
        ]" :paginator="$categories">
            @forelse($categories as $c)
                <tr class="hover:bg-surface-50/50 group transition-colors">
                    <td class="px-4 py-3.5 font-bold text-surface-800">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-surface-100 flex items-center justify-center text-surface-400">
                                <x-icon name="tag" class="w-4 h-4" />
                            </div>
                            {{ $c->name }}
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-500 text-sm italic">{{ $c->description ?? 'Sin descripción' }}</td>
                    <td class="px-4 py-3.5">
                        <x-badge :text="$c->state ? 'Activo' : 'Inactivo'" :color="$c->state ? 'success' : 'danger'" />
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1 transition-opacity">
                            <button @click="$dispatch('open-modal-category', { category: {{ json_encode($c) }} })" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-primary-600 transition-colors">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </button>
                            <button @click="confirmDelete({{ $c->id }})" class="p-2 rounded-lg hover:bg-surface-100 text-surface-400 hover:text-red-600 transition-colors">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-surface-400">No hay categorías para mostrar.</td>
                </tr>
            @endforelse
        </x-table>
    </x-card>

    <x-modal id="category" title="Gestión de Categoría" size="md">
        <form @submit.prevent="submitForm">
            <div class="space-y-4">
                <x-input x-model="form.name" label="Nombre de Categoría" placeholder="Ej: Electrónicos, Ropa, etc." required />
                <div>
                    <label class="block text-sm font-semibold text-surface-700 mb-1.5">Descripción</label>
                    <textarea x-model="form.description" rows="3" placeholder="Detalles de la categoría (opcional)" class="w-full rounded-lg border border-surface-200 px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-all"></textarea>
                </div>
                <div class="flex items-center gap-3 p-3 bg-surface-50 rounded-lg border border-surface-100">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" x-model="form.state" class="sr-only peer">
                        <div class="w-11 h-6 bg-surface-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-500"></div>
                        <span class="ml-3 text-sm font-medium text-surface-700">Categoría Activa</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-surface-100">
                <x-btn variant="outline" size="sm" type="button" @click="$dispatch('close-modal-category')">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" type="submit" x-bind:disabled="loading" x-bind:loading="loading">
                    <span x-text="editMode ? 'Actualizar Categoría' : 'Crear Categoría'"></span>
                </x-btn>
            </div>
        </form>
    </x-modal>
</div>

@push('scripts')
<script>
function categoryModule() {
    return {
        search: '{{ $search ?? '' }}',
        editMode: false,
        loading: false,
        deleteId: null,
        form: { id: '', name: '', description: '', state: true },
        performSearch() {
            const url = new URL(window.location.href);
            if (this.search) url.searchParams.set('search', this.search);
            else url.searchParams.delete('search');
            window.location.href = url.toString();
        },
        initForm(detail) {
            if (detail && detail.category) {
                const c = detail.category;
                this.editMode = true;
                this.form = { id: c.id, name: c.name, description: c.description || '', state: c.state == 1 };
            } else {
                this.editMode = false;
                this.form = { id: '', name: '', description: '', state: true };
            }
        },
        confirmDelete(id) {
            this.deleteId = id;
            this.$dispatch('open-modal-delete-confirm');
        },
        async deleteCategory() {
            if (!this.deleteId) return;
            try {
                const response = await fetch(`{{ url('categories') }}/${this.deleteId}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                if (response.ok) window.location.reload();
            } catch (e) { console.error(e); }
        },
        async submitForm() {
            if (this.loading) return;
            this.loading = true;
            const url = this.editMode ? `{{ url('categories') }}/${this.form.id}` : '{{ route('inventory.categories.store') }}';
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

