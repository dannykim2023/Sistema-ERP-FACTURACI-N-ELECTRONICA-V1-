@extends('layouts.app')
@section('title', 'Contactos')
@section('page-header')
    <x-page-header title="Contactos" description="Directorio de clientes y proveedores">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-contact')">Nuevo Contacto</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$ubigeos = [
    ['cod' => '150101', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Lima'],
    ['cod' => '150102', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Ancón'],
    ['cod' => '150103', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Ate'],
    ['cod' => '150104', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Barranco'],
    ['cod' => '150105', 'dep' => 'Lima', 'prov' => 'Lima', 'dist' => 'Breña'],
    ['cod' => '140101', 'dep' => 'Arequipa', 'prov' => 'Arequipa', 'dist' => 'Arequipa'],
    ['cod' => '120101', 'dep' => 'Cusco', 'prov' => 'Cusco', 'dist' => 'Cusco'],
];
@endphp

@section('content')
    {{-- Tab Navigation --}}
    <div x-data="{ tab: 'todos' }" class="space-y-6">
        <div class="flex items-center gap-1 bg-surface-100 rounded-lg p-1 w-fit">
            <button @click="tab = 'todos'"
                :class="tab === 'todos' ? 'bg-white shadow-sm text-surface-800' : 'text-surface-500 hover:text-surface-700'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-all cursor-pointer">Todos <span
                    class="ml-1 text-xs bg-surface-200 px-1.5 py-0.5 rounded-full">86</span></button>
            <button @click="tab = 'clientes'"
                :class="tab === 'clientes' ? 'bg-white shadow-sm text-surface-800' : 'text-surface-500 hover:text-surface-700'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-all cursor-pointer">Clientes <span
                    class="ml-1 text-xs bg-surface-200 px-1.5 py-0.5 rounded-full">48</span></button>
            <button @click="tab = 'proveedores'"
                :class="tab === 'proveedores' ? 'bg-white shadow-sm text-surface-800' :
                    'text-surface-500 hover:text-surface-700'"
                class="px-4 py-2 rounded-md text-sm font-medium transition-all cursor-pointer">Proveedores <span
                    class="ml-1 text-xs bg-surface-200 px-1.5 py-0.5 rounded-full">38</span></button>
        </div>

        <x-card :padding="false">
            <div class="p-4 border-b border-surface-100">
                <div class="relative max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" placeholder="Buscar contacto..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-300 text-sm focus:ring-2 focus:ring-primary-500/30 focus:border-primary-400 outline-none transition-all"
                        id="search-contactos">
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-surface-100 bg-surface-50/50">
                            <th
                                class="text-left px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">
                                Contacto</th>
                            <th
                                class="text-left px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">
                                Tipo</th>
                            <th
                                class="text-left px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">
                                Documento</th>
                            <th
                                class="text-left px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">
                                Teléfono</th>
                            <th
                                class="text-left px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">
                                Email</th>
                            <th
                                class="text-right px-5 py-3.5 text-xs font-semibold text-surface-400 uppercase tracking-wider">
                                Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-50">
                        @foreach ([['nombre' => 'Comercial Andina S.A.C.', 'tipo' => 'Cliente', 'doc' => '20512345678', 'tel' => '01-234-5678', 'email' => 'ventas@andina.com'], ['nombre' => 'Distribuidora Materiales S.A.', 'tipo' => 'Proveedor', 'doc' => '20601234567', 'tel' => '01-876-5432', 'email' => 'ventas@distmat.pe'], ['nombre' => 'María García López', 'tipo' => 'Cliente', 'doc' => '45678901', 'tel' => '987-654-321', 'email' => 'maria@gmail.com'], ['nombre' => 'Aceros del Perú S.A.C.', 'tipo' => 'Proveedor', 'doc' => '20487654321', 'tel' => '01-345-6789', 'email' => 'ventas@aceroperu.com']] as $contacto)
                            <tr class="hover:bg-surface-50/50 transition-colors group">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-9 h-9 rounded-full {{ $contacto['tipo'] === 'Cliente' ? 'bg-gradient-to-br from-blue-100 to-blue-200 text-blue-700' : 'bg-gradient-to-br from-purple-100 to-purple-200 text-purple-700' }} flex items-center justify-center text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($contacto['nombre'], 0, 2)) }}
                                        </div>
                                        <span class="font-medium text-surface-800">{{ $contacto['nombre'] }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5"><x-badge :text="$contacto['tipo']" :color="$contacto['tipo'] === 'Cliente' ? 'primary' : 'info'" /></td>
                                <td class="px-5 py-3.5 text-surface-600 font-mono text-xs">{{ $contacto['doc'] }}</td>
                                <td class="px-5 py-3.5 text-surface-600">{{ $contacto['tel'] }}</td>
                                <td class="px-5 py-3.5 text-surface-600">{{ $contacto['email'] }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <div
                                        class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button
                                            class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500 transition-colors cursor-pointer"
                                            title="Editar"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg></button>
                                        <button
                                            class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500 transition-colors cursor-pointer"
                                            title="Eliminar"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <x-modal id="contact" title="Nuevo Contacto" size="lg">
        <div x-data="contactForm()">
            <form id="contact-form" @submit.prevent="submitForm()">
                <div class="space-y-4">
                    <div class="flex gap-2 mb-4">
                        <button type="button" @click="form.type = 'cliente'" :class="form.type === 'cliente' ? 'bg-primary-500 text-white' : 'bg-surface-100 text-surface-600'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Cliente</button>
                        <button type="button" @click="form.type = 'proveedor'" :class="form.type === 'proveedor' ? 'bg-primary-500 text-white' : 'bg-surface-100 text-surface-600'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Proveedor</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Tipo de Documento <span class="text-danger-500">*</span></label>
                            <select x-model="form.document_type" @change="onDocumentTypeChange()" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                                <option value="">Seleccionar</option>
                                <option value="DNI">DNI</option>
                                <option value="RUC">RUC</option>
                                <option value="CE">Carnet de Extranjería</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Número de Documento <span class="text-danger-500">*</span></label>
                            <div class="flex gap-2">
                                <input x-model="form.document_number" @input="validateDocument()" type="text" :placeholder="documentPlaceholder" class="flex-1 rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none" required>
                                <button type="button" @click="searchSunat()" class="px-3 py-2 bg-surface-100 hover:bg-surface-200 rounded-lg text-sm text-surface-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </button>
                            </div>
                            <p x-show="form.document_error" class="mt-1 text-xs text-danger-500" x-text="form.document_error"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input x-model="form.name" name="name" label="Razón Social / Nombre" placeholder="Nombre completo o razón social" required />
                        <x-input x-model="form.trade_name" name="trade_name" label="Nombre Comercial" placeholder="Nombre comercial" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input x-model="form.phone" name="phone" label="Teléfono" placeholder="+51 999 999 999" />
                        <x-input x-model="form.email" name="email" label="Email" type="email" placeholder="correo@ejemplo.com" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-surface-700 mb-1.5">Dirección</label>
                        <input x-model="form.address" type="text" placeholder="Dirección completa" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Ubigeo</label>
                            <select x-model="form.ubigeo" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="">Seleccionar</option>
                                @foreach($ubigeos as $u)
                                    <option value="{{ $u['cod'] }}">{{ $u['dist'] }}, {{ $u['prov'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Código Postal</label>
                            <input x-model="form.postal_code" type="text" placeholder="1501" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Condición</label>
                            <select x-model="form.condition" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="habido">Habido</option>
                                <option value="nhabido">No Habido</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-surface-700 mb-1.5">Estado</label>
                            <select x-model="form.state" class="w-full rounded-lg border border-surface-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-contact')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" onclick="document.getElementById('contact-form').submit()">Guardar Contacto</x-btn>
        </x-slot:footer>
    </x-modal>

    <script>
    function contactForm() {
        return {
            form: {
                type: 'cliente',
                document_type: '',
                document_number: '',
                document_error: '',
                name: '',
                trade_name: '',
                phone: '',
                email: '',
                address: '',
                ubigeo: '',
                postal_code: '',
                condition: 'habido',
                state: '1'
            },
            get documentPlaceholder() {
                const placeholders = {
                    'DNI': '12345678',
                    'RUC': '20123456789',
                    'CE': '001234567'
                };
                return placeholders[this.form.document_type] || 'Número de documento';
            },
            onDocumentTypeChange() {
                this.form.document_number = '';
                this.form.document_error = '';
                this.form.name = '';
            },
            validateDocument() {
                const docType = this.form.document_type;
                const docNum = this.form.document_number;
                this.form.document_error = '';

                if (!docType || !docNum) return;

                let valid = false;
                let minLen = 0;

                if (docType === 'DNI') {
                    minLen = 8;
                    valid = /^\d{8}$/.test(docNum);
                    this.form.document_error = valid ? '' : 'DNI debe tener 8 dígitos';
                } else if (docType === 'RUC') {
                    minLen = 11;
                    valid = /^\d{11}$/.test(docNum);
                    this.form.document_error = valid ? '' : 'RUC debe tener 11 dígitos';
                } else if (docType === 'CE') {
                    minLen = 9;
                    valid = /^\d{9}$/.test(docNum);
                    this.form.document_error = valid ? '' : 'CE debe tener 9 dígitos';
                }

                if (docNum.length > minLen) {
                    this.form.document_number = docNum.substring(0, minLen);
                }
            },
            searchSunat() {
                const docType = this.form.document_type;
                const docNum = this.form.document_number;

                if (this.form.document_error || !docType || !docNum) {
                    alert('Ingrese un documento válido primero');
                    return;
                }

                console.log('Consultando:', docType, docNum);
            },
            submitForm() {
                console.log('Contact:', this.form);
                $dispatch('close-modal-contact');
            }
        }
    }
    </script>
@endsection
