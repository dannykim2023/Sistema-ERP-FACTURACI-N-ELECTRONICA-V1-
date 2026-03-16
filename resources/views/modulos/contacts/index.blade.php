@extends('layouts.app')
@section('title', 'Contactos')
@section('page-header')
    <x-page-header title="Contactos" description="Directorio unificado de clientes y proveedores">
        <x-slot:actions>
            <x-btn variant="outline" size="sm" icon="arrow-down-tray" href="#">Exportar</x-btn>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('new-contact')">Nuevo Contacto</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
    $ubigeos = [
        ['cod' => '150101', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Lima'],
        ['cod' => '150103', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Ate'],
        ['cod' => '150104', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Barranco'],
        ['cod' => '150118', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Miraflores'],
        ['cod' => '150130', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'San Isidro'],
        ['cod' => '150132', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'San Juan de Lurigancho'],
        ['cod' => '150140', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Santiago de Surco'],
        ['cod' => '140101', 'dep' => 'Arequipa', 'prov' => 'Arequipa', 'dist' => 'Arequipa'],
        ['cod' => '120101', 'dep' => 'Cusco', 'prov' => 'Cusco', 'dist' => 'Cusco'],
        ['cod' => '130101', 'dep' => 'La Libertad', 'prov' => 'Trujillo', 'dist' => 'Trujillo'],
        ['cod' => '070101', 'dep' => 'Callao', 'prov' => 'Callao', 'dist' => 'Callao'],
    ];

    $clientes = $contacts->filter(fn($c) => $c->type === 'cliente');
    $proveedores = $contacts->filter(fn($c) => $c->type === 'proveedor');

    function getBadgeColor($type)
    {
        return $type === 'cliente' ? 'primary' : 'info';
    }
@endphp

@section('content')
    <div x-data="contactForm()" x-on:confirm-delete.window="deleteContact()"
        x-on:new-contact.window="resetForm(); $dispatch('open-modal-contact')" class="space-y-6 overflow-x-hidden">

        {{-- Widgets dinámicos por tab --}}
        <div x-show="tab === 'todos'" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <x-widget title="Total Contactos" value="{{ $stats['total'] }}" icon="users" color="primary" />
            <x-widget title="Clientes" value="{{ $stats['clientes'] }}" icon="user" color="success" />
            <x-widget title="Proveedores" value="{{ $stats['proveedores'] }}" icon="building" color="info" />
            <x-widget title="Inactivos" value="{{ $stats['inactivos'] }}" icon="x-circle" color="danger" />
        </div>
        <div x-show="tab === 'clientes'" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <x-widget title="Total Clientes" value="{{ $stats['clientes'] }}" icon="users" color="primary" />
            <x-widget title="Activos" value="{{ $stats['clientes'] }}" icon="check-circle" color="success" />
        </div>
        <div x-show="tab === 'proveedores'" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <x-widget title="Total Proveedores" value="{{ $stats['proveedores'] }}" icon="building" color="primary" />
            <x-widget title="Activos" value="{{ $stats['proveedores'] }}" icon="check-circle" color="success" />
        </div>

        {{-- Tab bar --}}
        <div class="flex items-center gap-1 bg-surface-100 rounded-lg p-1 w-fit">
            <button @click="switchTab('todos')"
                :class="tab === 'todos' ? 'bg-white shadow-sm text-surface-800 font-semibold' :
                    'text-surface-500 hover:text-surface-700'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-all cursor-pointer">
                Todos <span class="ml-1 text-xs bg-surface-200 px-1.5 py-0.5 rounded-full">{{ $stats['total'] }}</span>
            </button>
            <button @click="switchTab('clientes')"
                :class="tab === 'clientes' ? 'bg-white shadow-sm text-surface-800 font-semibold' :
                    'text-surface-500 hover:text-surface-700'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-all cursor-pointer">
                Clientes <span
                    class="ml-1 text-xs bg-surface-200 px-1.5 py-0.5 rounded-full">{{ $stats['clientes'] }}</span>
            </button>
            <button @click="switchTab('proveedores')"
                :class="tab === 'proveedores' ? 'bg-white shadow-sm text-surface-800 font-semibold' :
                    'text-surface-500 hover:text-surface-700'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-all cursor-pointer">
                Proveedores <span
                    class="ml-1 text-xs bg-surface-200 px-1.5 py-0.5 rounded-full">{{ $stats['proveedores'] }}</span>
            </button>
        </div>

        <x-card :padding="false">
            {{-- Filtros --}}
            <div class="p-4 border-b border-surface-100">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1 max-w-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" x-model="search" @keyup.enter="performSearch()" placeholder="Buscar por nombre, documento..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    </div>

                    <select class="rounded-lg border border-surface-200 text-sm px-3 py-2.5 bg-white cursor-pointer">
                        <option value="">Estado: Todos</option>
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
            </div>

            {{-- Tabla TODOS --}}
            <div x-show="tab === 'todos'">
                <x-table :headers="[
                    ['label' => 'Contacto'],
                    ['label' => 'Tipo'],
                    ['label' => 'Documento'],
                    ['label' => 'Ciudad'],
                    ['label' => 'Teléfono'],
                    ['label' => 'Email'],
                    ['label' => 'Estado'],
                    ['label' => '', 'class' => 'w-28'],
                ]">
                    @foreach ($contacts as $c)
                        <tr class="hover:bg-surface-50/50 transition-colors group">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-full bg-gradient-to-br {{ $c->type === 'cliente' ? 'from-primary-400 to-primary-600' : 'from-sky-400 to-sky-600' }} flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($c->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('contacts.show', $c) }}" class="font-semibold text-surface-800 text-sm hover:text-primary-600 transition-colors">{{ $c->name }}</a>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5"><x-badge :text="ucfirst($c->type)" :color="getBadgeColor($c->type)" /></td>
                            <td class="px-4 py-3.5">
                                <span
                                    class="text-xs font-medium text-surface-500 bg-surface-100 px-1.5 py-0.5 rounded mr-1">{{ $c->document_type }}</span>
                                <span class="text-sm font-mono text-surface-600">{{ $c->document_number }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-surface-500 text-sm">Lima</td>
                            <td class="px-4 py-3.5 text-surface-600 text-sm">{{ $c->phone }}</td>
                            <td class="px-4 py-3.5 text-surface-500 text-sm">{{ $c->email }}</td>
                            <td class="px-4 py-3.5">
                                <x-badge :text="$c->status ? 'Activo' : 'Inactivo'" :color="$c->status ? 'success' : 'danger'" />
                            </td>
                            <td class="px-4 py-3.5">
                                <div
                                    class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('contacts.show', $c) }}"
                                        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"
                                        title="Ver">
                                        <x-icon name="eye" class="w-4 h-4" />
                                    </a>
                                    <button
                                        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"
                                        title="Editar" @click="editContact({{ json_encode($c) }})">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                    </button>
                                    <button
                                        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"
                                        title="Eliminar" @click="confirmDelete({{ $c->id }})">
                                        <x-icon name="trash" class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            </div>

            {{-- Tabla CLIENTES --}}
            <div x-show="tab === 'clientes'">
                <x-table :headers="[
                    ['label' => 'Cliente'],
                    ['label' => 'Documento'],
                    ['label' => 'Ciudad'],
                    ['label' => 'Contacto'],
                    ['label' => 'Vendedor'],
                    ['label' => 'Total Compras', 'class' => 'text-right'],
                    ['label' => 'Estado'],
                    ['label' => '', 'class' => 'w-28'],
                ]">
                    @foreach ($clientes as $c)
                        <tr class="hover:bg-surface-50/50 transition-colors group">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($c->name, 0, 2)) }}
                                    </div>
                                    <a href="{{ route('contacts.show', $c) }}" class="font-semibold text-surface-800 text-sm hover:text-primary-600 transition-colors">{{ $c->name }}</a>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span
                                    class="text-xs font-medium text-surface-500 bg-surface-100 px-1.5 py-0.5 rounded mr-1">{{ $c->document_type }}</span>
                                <span class="text-sm font-mono text-surface-600">{{ $c->document_number }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-surface-500 text-sm">Lima</td>
                            <td class="px-4 py-3.5">
                                <p class="text-sm text-surface-600">{{ $c->phone }}</p>
                                <p class="text-xs text-surface-400">{{ $c->email }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-surface-500 text-sm">—</td>
                            <td class="px-4 py-3.5 text-right font-bold text-surface-800">S/ 0.00</td>
                            <td class="px-4 py-3.5"><x-badge :text="$c->status ? 'Activo' : 'Inactivo'" :color="$c->status ? 'success' : 'danger'" /></td>
                            <td class="px-4 py-3.5">
                                <div
                                    class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('contacts.show', $c) }}"
                                        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"
                                        title="Ver"><x-icon name="eye" class="w-4 h-4" /></a>
                                    <button
                                        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"
                                        title="Editar" @click="editContact({{ json_encode($c) }})"><x-icon
                                            name="pencil" class="w-4 h-4" /></button>
                                    <button
                                        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"
                                        title="Eliminar" @click="confirmDelete({{ $c->id }})"><x-icon
                                            name="trash" class="w-4 h-4" /></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            </div>

            {{-- Tabla PROVEEDORES --}}
            <div x-show="tab === 'proveedores'">
                <x-table :headers="[
                    ['label' => 'Proveedor'],
                    ['label' => 'Documento'],
                    ['label' => 'Ciudad'],
                    ['label' => 'Contacto'],
                    ['label' => 'Condición SUNAT'],
                    ['label' => 'Estado'],
                    ['label' => '', 'class' => 'w-28'],
                ]">
                    @foreach ($proveedores as $c)
                        <tr class="hover:bg-surface-50/50 transition-colors group">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-full bg-gradient-to-br from-sky-400 to-sky-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($c->name, 0, 2)) }}
                                    </div>
                                    <a href="{{ route('contacts.show', $c) }}" class="font-semibold text-surface-800 text-sm hover:text-primary-600 transition-colors">{{ $c->name }}</a>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span
                                    class="text-xs font-medium text-surface-500 bg-surface-100 px-1.5 py-0.5 rounded mr-1">{{ $c->document_type }}</span>
                                <span class="text-sm font-mono text-surface-600">{{ $c->document_number }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-surface-500 text-sm">Lima</td>
                            <td class="px-4 py-3.5">
                                <p class="text-sm text-surface-600">{{ $c->phone }}</p>
                                <p class="text-xs text-surface-400">{{ $c->email }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <x-badge text="Habido" color="success" />
                            </td>
                            <td class="px-4 py-3.5"><x-badge :text="$c->status ? 'Activo' : 'Inactivo'" :color="$c->status ? 'success' : 'danger'" /></td>
                            <td class="px-4 py-3.5">
                                <div
                                    class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button
                                        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500"
                                        title="Ver"><x-icon name="eye" class="w-4 h-4" /></button>
                                    <button
                                        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500"
                                        title="Editar" @click="editContact({{ json_encode($c) }})"><x-icon
                                            name="pencil" class="w-4 h-4" /></button>
                                    <button
                                        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500"
                                        title="Eliminar" @click="confirmDelete({{ $c->id }})"><x-icon
                                            name="trash" class="w-4 h-4" /></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            </div>

        </x-card>

        {{-- ============================================================
         MODAL: NUEVO / EDITAR CONTACTO — Dinámico según tipo
         ============================================================ --}}
        <x-modal id="contact" title="Contacto" size="md">
            <div x-on:submit-contact.window="submitContact()">
                {{-- Selector tipo: Cliente / Proveedor --}}
                <div class="grid grid-cols-2 gap-3 mb-6">
                    <button type="button" @click="form.contactType = 'cliente'"
                        :class="form.contactType === 'cliente' ? 'bg-primary-500 text-white shadow-sm' :
                            'bg-surface-100 text-surface-600 hover:bg-surface-200'"
                        class="px-4 py-2.5 rounded-lg text-sm font-semibold transition-all">
                        Cliente
                    </button>
                    <button type="button" @click="form.contactType = 'proveedor'"
                        :class="form.contactType === 'proveedor' ? 'bg-sky-500 text-white shadow-sm' :
                            'bg-surface-100 text-surface-600 hover:bg-surface-200'"
                        class="px-4 py-2.5 rounded-lg text-sm font-semibold transition-all">
                        Proveedor
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-surface-700">Tipo de Documento</label>
                            <select x-model="form.document_type" @change="onDocTypeChange()"
                                class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="DNI">DNI</option>
                                <option value="RUC">RUC</option>
                                <option value="CE">C.E.</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-surface-700">N° Documento</label>
                            <div class="flex gap-2">
                                <input x-model="form.document_number" @input="validateDoc()" type="text"
                                    :placeholder="docPlaceholder"
                                    class="flex-1 min-w-0 rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none font-medium">
                                <button type="button" @click="lookupDoc()"
                                    class="px-2.5 bg-primary-50 hover:bg-primary-100 rounded-lg text-primary-600 hover:text-primary-700 transition-colors border border-primary-100 flex items-center justify-center gap-1.5 group flex-shrink-0"
                                    title="Consultar en RENIEC/SUNAT">
                                    <template x-if="!searching">
                                        <div class="flex items-center gap-1.5">
                                            <x-icon name="magnifying-glass"
                                                class="w-3.5 h-3.5 group-hover:scale-110 transition-transform" />

                                        </div>
                                    </template>
                                    <template x-if="searching">
                                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                        </svg>
                                    </template>
                                </button>
                            </div>
                        </div>
                    </div>

                    <x-input x-model="form.name" name="name" label="Nombre / Razón Social"
                        placeholder="Nombre completo o razón social" />

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input x-model="form.phone" name="phone" label="Teléfono" placeholder="999 999 999" />
                        <x-input x-model="form.email" name="email" label="Email" type="email"
                            placeholder="correo@ejemplo.com" />
                    </div>

                    <x-input x-model="form.address" name="address" label="Dirección" placeholder="Dirección completa" />

                    <div x-show="form.id"
                        class="flex items-center gap-3 bg-surface-50 p-3 rounded-lg border border-surface-100">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="form.active" class="sr-only peer">
                            <div
                                class="w-11 h-6 bg-surface-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-500">
                            </div>
                            <span class="ml-3 text-sm font-medium text-surface-700">Estado Activo</span>
                        </label>
                    </div>
                </div>
            </div>
            <x-slot:footer>
                <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-contact')">Cancelar</x-btn>
                <x-btn variant="primary" size="sm" @click="$dispatch('submit-contact')">Guardar Contacto</x-btn>
            </x-slot:footer>
        </x-modal>
    </div>



    @push('scripts')
        <script>
            function contactForm() {
                return {
                    tab: '{{ $type ?? 'todos' }}',
                    search: '{{ $search ?? '' }}',
                    searching: false,
                    deleteId: null,
                    form: {
                        id: null,
                        contactType: 'cliente',
                        document_type: 'DNI',
                        document_number: '',
                        doc_error: '',
                        name: '',
                        phone: '',
                        email: '',
                        address: '',
                        active: true,
                    },
                    get docPlaceholder() {
                        return {
                            DNI: 'Ej: 12345678',
                            RUC: 'Ej: 20123456789',
                            CE: 'Ej: 001234567',
                            PAS: 'N° de pasaporte'
                        } [this.form.document_type] || 'Número de documento';
                    },
                    performSearch() {
                        const url = new URL(window.location.href);
                        if (this.search) {
                            url.searchParams.set('search', this.search);
                        } else {
                            url.searchParams.delete('search');
                        }
                        url.searchParams.set('type', this.tab);
                        window.location.href = url.toString();
                    },
                    switchTab(type) {
                        this.tab = type;
                        this.performSearch();
                    },
                    resetForm() {
                        this.form = {
                            id: null,
                            contactType: 'cliente',
                            document_type: 'DNI',
                            document_number: '',
                            doc_error: '',
                            name: '',
                            phone: '',
                            email: '',
                            address: '',
                            active: true,
                        };
                    },
                    onDocTypeChange() {
                        this.form.document_number = '';
                        this.form.doc_error = '';
                        this.form.name = '';
                    },
                    validateDoc() {
                        const t = this.form.document_type,
                            n = this.form.document_number;
                        this.form.doc_error = '';
                        if (!t || !n) return;
                        const rules = {
                            DNI: {
                                len: 8,
                                re: /^\d{8}$/
                            },
                            RUC: {
                                len: 11,
                                re: /^\d{11}$/
                            },
                            CE: {
                                len: 9,
                                re: /^\d{9}$/
                            }
                        };
                        const rule = rules[t];
                        if (rule) {
                            if (n.length > rule.len) this.form.document_number = n.substring(0, rule.len);
                            if (!rule.re.test(this.form.document_number)) this.form.doc_error =
                                `${t} debe tener ${rule.len} dígitos numéricos.`;
                        }
                    },
                    lookupDoc() {
                        if (this.form.doc_error || !this.form.document_number) return;
                        this.searching = true;
                        setTimeout(() => {
                            this.searching = false;
                            if (this.form.document_type === 'RUC') {
                                this.form.name = 'EMPRESA EJEMPLO S.A.C.';
                                this.form.address = 'Av. Ejemplo 123, Lima';
                            } else if (this.form.document_type === 'DNI') {
                                this.form.name = 'APELLIDO APELLIDO NOMBRE';
                            }
                        }, 1400);
                    },
                    editContact(contact) {
                        this.form = {
                            id: contact.id,
                            contactType: contact.type,
                            document_type: contact.document_type,
                            document_number: contact.document_number,
                            name: contact.name,
                            phone: contact.phone || '',
                            email: contact.email || '',
                            address: contact.address || '',
                            active: contact.status == 1,
                        };
                        this.$dispatch('open-modal-contact');
                    },
                    confirmDelete(id) {
                        this.deleteId = id;
                        this.$dispatch('open-modal-delete-confirm');
                    },
                    async deleteContact() {
                        if (!this.deleteId) return;
                        try {
                            const res = await fetch(`/contacts/${this.deleteId}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            });
                            if (res.ok) {
                                this.$dispatch('close-modal-delete-confirm');
                                window.dispatchEvent(new CustomEvent('notify', {
                                    detail: {
                                        message: 'Eliminado correctamente',
                                        type: 'success'
                                    }
                                }));
                                setTimeout(() => window.location.reload(), 1000);
                            }
                        } catch (e) {
                            console.error(e);
                        }
                    },
                    async submitContact() {
                        if (!this.form.document_type || !this.form.document_number || !this.form.name) {
                            alert('Completa los campos obligatorios.');
                            return;
                        }

                        const isEdit = !!this.form.id;
                        const url = isEdit ? `/contacts/${this.form.id}` : '{{ route('contacts.store') }}';
                        const method = isEdit ? 'PUT' : 'POST';

                        try {
                            const response = await fetch(url, {
                                method: method,
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    type: this.form.contactType,
                                    document_type: this.form.document_type,
                                    document_number: this.form.document_number,
                                    name: this.form.name,
                                    phone: this.form.phone,
                                    email: this.form.email,
                                    address: this.form.address,
                                    status: this.form.active ? 1 : 0
                                })
                            });

                            if (response.ok) {
                                this.$dispatch('close-modal-contact');
                                window.dispatchEvent(new CustomEvent('notify', {
                                    detail: {
                                        message: 'Contacto guardado correctamente',
                                        type: 'success'
                                    }
                                }));
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1500);
                            } else {
                                const data = await response.json();
                                window.dispatchEvent(new CustomEvent('notify', {
                                    detail: {
                                        message: data.message || 'Error al guardar el contacto',
                                        type: 'error'
                                    }
                                }));
                            }
                        } catch (error) {
                            console.error('Error:', error);
                            window.dispatchEvent(new CustomEvent('notify', {
                                detail: {
                                    message: 'Error de red al conectar con el servidor',
                                    type: 'error'
                                }
                            }));
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection
