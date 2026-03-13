@extends('layouts.app')

@section('title', 'Clientes')

@section('page-header')
    <x-page-header title="Clientes" description="Gestiona tus clientes">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="plus" @click="$dispatch('open-modal-client')">Nuevo Cliente</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@php
$clients = collect([
    (object)['id' => 1, 'name' => 'Comercial Andina S.A.C.', 'trade_name' => 'Andina', 'document_type' => 'RUC', 'document_number' => '20123456789', 'phone' => '01-2345678', 'email' => 'ventas@andina.com', 'state' => 1],
    (object)['id' => 2, 'name' => 'Constructora Norte S.A.C.', 'trade_name' => 'Conorte', 'document_type' => 'RUC', 'document_number' => '20123456790', 'phone' => '01-8765432', 'email' => 'info@norte.com', 'state' => 1],
    (object)['id' => 3, 'name' => 'María García López', 'trade_name' => null, 'document_type' => 'DNI', 'document_number' => '45678901', 'phone' => '987654321', 'email' => 'maria@gmail.com', 'state' => 1],
    (object)['id' => 4, 'name' => 'Tech Solutions S.A.', 'trade_name' => 'TechCorp', 'document_type' => 'RUC', 'document_number' => '10456789234', 'phone' => '01-3456789', 'email' => 'ventas@tech.com', 'state' => 1],
    (object)['id' => 5, 'name' => 'Juan Pérez Torres', 'trade_name' => null, 'document_type' => 'DNI', 'document_number' => '12345678', 'phone' => '912345678', 'email' => 'juan@gmail.com', 'state' => 1],
]);
$search = '';
@endphp

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-widget title="Total Clientes" value="{{ $clients->count() }}" icon="users" color="primary" />
        <x-widget title="Personas" value="{{ $clients->where('document_type', 'DNI')->count() }}" icon="user" color="info" />
        <x-widget title="Empresas" value="{{ $clients->where('document_type', '!=', 'DNI')->count() }}" icon="building" color="success" />
    </div>

    <x-card :padding="false">
        <div class="p-4 border-b border-surface-100">
            <div class="relative max-w-md">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" placeholder="Buscar cliente..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-surface-200 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none">
            </div>
        </div>

        <x-table :headers="[
            ['label' => 'Cliente'],
            ['label' => 'Documento'],
            ['label' => 'Teléfono'],
            ['label' => 'Email'],
            ['label' => 'Estado'],
            ['label' => '', 'class' => 'w-32']
        ]">
            @forelse($clients as $client)
                <tr class="hover:bg-surface-50/50">
                    <td class="px-4 py-3.5">
                        <div>
                            <p class="font-medium text-surface-800">{{ $client->name }}</p>
                            @if($client->trade_name)
                            <p class="text-xs text-surface-400">{{ $client->trade_name }}</p>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $client->document_type }}: {{ $client->document_number }}</td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $client->phone ?? '-' }}</td>
                    <td class="px-4 py-3.5 text-surface-600">{{ $client->email ?? '-' }}</td>
                    <td class="px-4 py-3.5">
                        @if($client->state == 1)
                            <x-badge text="Activo" color="success" />
                        @else
                            <x-badge text="Inactivo" color="danger" />
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500" title="Ver">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            </button>
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500" title="Editar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </button>
                            <button class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500" title="Eliminar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-surface-400">
                        <p>No hay clientes registrados</p>
                    </td>
                </tr>
            @endforelse
        </x-table>
        
        <div class="flex items-center justify-between px-4 py-3 border-t border-surface-100">
            <p class="text-sm text-surface-400">Mostrando 1 a {{ $clients->count() }} de {{ $clients->count() }}</p>
        </div>
    </x-card>

    <x-modal id="client" title="Nuevo Cliente" size="lg">
        <div x-data="clientForm()">
            <form id="client-form" @submit.prevent="submitForm()">
                <div class="space-y-4">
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
                                <button type="button" @click="searchSunat()" class="px-3 py-2 bg-surface-100 hover:bg-surface-200 rounded-lg text-sm text-surface-600">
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

                    <x-input x-model="form.address" name="address" label="Dirección" placeholder="Dirección completa" />
                </div>
            </form>
        </div>
        <x-slot:footer>
            <x-btn variant="outline" size="sm" @click="$dispatch('close-modal-client')">Cancelar</x-btn>
            <x-btn variant="primary" size="sm" @click="submitForm()">Guardar Cliente</x-btn>
        </x-slot:footer>
    </x-modal>

    <script>
    function clientForm() {
        return {
            form: {
                document_type: '',
                document_number: '',
                document_error: '',
                name: '',
                trade_name: '',
                phone: '',
                email: '',
                address: ''
            },
            get documentPlaceholder() {
                const placeholders = {'DNI': '12345678', 'RUC': '20123456789', 'CE': '001234567'};
                return placeholders[this.form.document_type] || 'Número de documento';
            },
            onDocumentTypeChange() {
                this.form.document_number = '';
                this.form.document_error = '';
            },
            validateDocument() {
                const docType = this.form.document_type;
                const docNum = this.form.document_number;
                this.form.document_error = '';
                if (!docType || !docNum) return;
                
                let valid = false;
                let minLen = docType === 'DNI' ? 8 : (docType === 'RUC' ? 11 : 9);
                valid = docType === 'DNI' ? /^\d{8}$/.test(docNum) : (docType === 'RUC' ? /^\d{11}$/.test(docNum) : /^\d{9}$/.test(docNum));
                
                if (!valid) this.form.document_error = docType + ' debe tener ' + minLen + ' dígitos';
                if (docNum.length > minLen) this.form.document_number = docNum.substring(0, minLen);
            },
            searchSunat() {
                if (this.form.document_error || !this.form.document_type || !this.form.document_number) {
                    alert('Ingrese un documento válido');
                    return;
                }
                console.log('Consultando:', this.form.document_type, this.form.document_number);
            },
            submitForm() {
                console.log('Cliente:', this.form);
                $dispatch('close-modal-client');
            }
        }
    }
    </script>
@endsection
