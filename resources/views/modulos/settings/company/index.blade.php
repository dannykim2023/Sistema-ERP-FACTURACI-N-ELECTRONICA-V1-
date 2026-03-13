@extends('layouts.app')

@section('title', 'Empresa')

@section('page-header')
    <x-page-header title="Datos de la Empresa" description="Configura la informacion de tu empresa">
        <x-slot:actions>
            <x-btn variant="primary" size="sm" icon="check">Guardar Cambios</x-btn>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Informacion General">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input label="Razon Social" placeholder="Nombre de la empresa" class="md:col-span-2" />
                    <x-input label="Nombre Comercial" placeholder="Nombre comercial" />
                    <x-input label="RUC" placeholder="12345678901" />
                    <x-input label="Direccion Fiscal" placeholder="Direccion completa" class="md:col-span-2" />
                    <x-input label="Distrito" placeholder="Distrito" />
                    <x-input label="Provincia" placeholder="Provincia" />
                    <x-input label="Departamento" placeholder="Departamento" />
                    <x-select name="regimen" label="Regimen" placeholder="Seleccionar regimen">
                        <option value="general">Regimen General</option>
                        <option value="mype">MYPE Tributario</option>
                        <option value="rus">RUS</option>
                    </x-select>
                </div>
            </x-card>

            <x-card title="Informacion de Contacto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input label="Telefono" placeholder="+51 999 999 999" />
                    <x-input label="Celular" placeholder="+51 999 999 999" />
                    <x-input label="Email" type="email" placeholder="contacto@empresa.com" class="md:col-span-2" />
                    <x-input label="Web" placeholder="https://empresa.com" class="md:col-span-2" />
                </div>
            </x-card>

            <x-card title="Configuracion de Facturacion">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input label="Serie de Factura" placeholder="F001" />
                    <x-input label="Serie de Boleta" placeholder="B001" />
                    <x-input label="Serie de Nota de Credito" placeholder="FC01" />
                    <x-input label="Serie de Nota de Debito" placeholder="FD01" />
                    <x-select name="igv" label="IGV (%)" class="md:col-span-2">
                        <option value="18">18%</option>
                        <option value="10">10%</option>
                    </x-select>
                </div>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Logo de la Empresa">
                <div class="text-center">
                    <div class="w-32 h-32 mx-auto bg-surface-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-12 h-12 text-surface-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <x-btn variant="outline" size="sm">Cambiar Logo</x-btn>
                    <p class="text-xs text-surface-400 mt-2">PNG o JPG, max 2MB</p>
                </div>
            </x-card>

            <x-card title="Timbrado">
                <div class="space-y-4">
                    <x-input label="Certificado Digital" type="file" />
                    <x-input label="Password del Certificado" type="password" placeholder="********" />
                    <div class="flex items-center justify-between p-3 rounded-lg bg-green-50 border border-green-100">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-sm text-green-700">Certificado vigente</span>
                        </div>
                        <span class="text-xs text-green-600">Exp: 12/2026</span>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
@endsection
