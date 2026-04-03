@extends('layouts.app')
@section('title', 'Configuración General')

@section('page-header')
    <x-page-header title="Configuración" description="Configura los datos principales de la empresa y opciones del sistema.">
    </x-page-header>
@endsection

@section('content')
    <div class="space-y-6">

        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl text-sm font-bold shadow-sm">
                <x-icon name="check-circle" class="w-5 h-5 shrink-0" />
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl text-sm font-bold shadow-sm">
                <x-icon name="exclamation-circle" class="w-5 h-5 shrink-0 mt-0.5" />
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('settings.general.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <x-card title="Datos de la Empresa" class="mb-6">
                
                {{-- Logo Upload (Alpine JS preview) --}}
                <div class="mb-8" x-data="imageUploader()">
                    <label class="block text-sm font-bold text-surface-700 mb-3">Logo de la Empresa</label>
                    <div class="flex items-center gap-6">
                        <div class="w-24 h-24 rounded-2xl border-2 border-dashed border-surface-200 flex items-center justify-center overflow-hidden bg-surface-50 relative group">
                            <template x-if="imageUrl">
                                <img :src="imageUrl" class="w-full h-full object-contain p-2" />
                            </template>
                            <template x-if="!imageUrl">
                                <x-icon name="photo" class="w-8 h-8 text-surface-300" />
                            </template>
                            
                            {{-- Overlay on hover --}}
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center transition-opacity cursor-pointer text-white" @click="$refs.fileInput.click()">
                                <x-icon name="arrow-up-tray" class="w-6 h-6" />
                            </div>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="logo" accept="image/*" class="hidden" x-ref="fileInput" @change="fileChosen">
                            <x-btn variant="outline" size="sm" type="button" icon="arrow-up-tray" @click="$refs.fileInput.click()">Subir nuevo logo</x-btn>
                            <p class="text-xs text-surface-400 mt-2 font-medium">Recomendado: Archivos PNG o JPG transparentes, resolución 500x500px máx 2MB.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">Nombre de la Empresa <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $company->name) }}" required class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow text-surface-800">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">RUC</label>
                        <input type="text" name="document_number" value="{{ old('document_number', $company->document_number) }}" class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow text-surface-800">
                    </div>
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">Dirección</label>
                        <input type="text" name="address" value="{{ old('address', $company->address) }}" class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow text-surface-800">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">Teléfono</label>
                        <input type="text" name="phone" value="{{ old('phone', $company->phone) }}" class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow text-surface-800">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email', $company->email) }}" class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow text-surface-800">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">Gerente General</label>
                        <input type="text" name="general_manager" value="{{ old('general_manager', $company->general_manager) }}" class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow text-surface-800">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">Representante Legal</label>
                        <input type="text" name="legal_representative" value="{{ old('legal_representative', $company->legal_representative) }}" class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow text-surface-800">
                    </div>
                </div>
            </x-card>

            <x-card title="Parámetros del Sistema" class="mb-10">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">Moneda Principal <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select name="currency" required class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow appearance-none text-surface-800 bg-white">
                                <option value="PEN" {{ old('currency', $company->currency) == 'PEN' ? 'selected' : '' }}>Soles (S/)</option>
                                <option value="USD" {{ old('currency', $company->currency) == 'USD' ? 'selected' : '' }}>Dólares (USD)</option>
                                <option value="EUR" {{ old('currency', $company->currency) == 'EUR' ? 'selected' : '' }}>Euros (€)</option>
                            </select>
                            <x-icon name="chevron-down" class="w-4 h-4 text-surface-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">Tasa IGV (%) <span class="text-red-500">*</span></label>
                        <input type="number" name="tax_rate" step="0.01" value="{{ old('tax_rate', $company->tax_rate) }}" required class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow text-surface-800">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-surface-700 mb-1.5">Zona Horaria <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select name="timezone" required class="w-full rounded-xl border border-surface-200 px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 outline-none transition-shadow appearance-none text-surface-800 bg-white">
                                <option value="America/Lima" {{ old('timezone', $company->timezone) == 'America/Lima' ? 'selected' : '' }}>America/Lima (PET)</option>
                                <option value="America/Bogota" {{ old('timezone', $company->timezone) == 'America/Bogota' ? 'selected' : '' }}>America/Bogota</option>
                                <option value="America/Mexico_City" {{ old('timezone', $company->timezone) == 'America/Mexico_City' ? 'selected' : '' }}>America/Mexico_City</option>
                            </select>
                            <x-icon name="chevron-down" class="w-4 h-4 text-surface-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" />
                        </div>
                    </div>
                </div>
            </x-card>

            <div class="flex justify-end pt-4 border-t border-surface-200">
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-8 py-3 rounded-xl font-bold bg-primary-600 text-white hover:bg-primary-700 shadow-xl shadow-primary-500/30 transition-all active:scale-95">
                    Guardar Cambios
                </button>
            </div>
        </form>

        {{-- Sections that were static placeholder below (Unchanged conceptually but kept out of the form) --}}
        
        <div class="mt-12 opacity-50 pr-4 relative">
            <div class="absolute inset-0 z-10 bg-white/50 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                <span class="bg-surface-800 text-white px-4 py-1.5 rounded-full text-xs font-bold shadow-lg">Próximamente</span>
            </div>
            <x-card title="Series de Comprobantes">
                <x-table :headers="[['label' => 'Tipo'],['label' => 'Serie'],['label' => 'Número Actual']]">
                    <tr class="hover:bg-surface-50/50">
                        <td class="px-4 py-3.5 text-surface-800 font-medium">Factura</td>
                        <td class="px-4 py-3.5 font-mono text-surface-600">F001</td>
                        <td class="px-4 py-3.5 text-surface-800">000124</td>
                    </tr>
                    <tr class="hover:bg-surface-50/50">
                        <td class="px-4 py-3.5 text-surface-800 font-medium">Boleta</td>
                        <td class="px-4 py-3.5 font-mono text-surface-600">B001</td>
                        <td class="px-4 py-3.5 text-surface-800">000089</td>
                    </tr>
                </x-table>
            </x-card>
        </div>

    </div>
@endsection

@push('scripts')
<script>
    function imageUploader() {
        return {
            imageUrl: '{{ $company->logo_path ? asset('storage/' . $company->logo_path) : '' }}',
            fileChosen(event) {
                const file = event.target.files[0];
                if (!file) return;
                
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = e => this.imageUrl = e.target.result;
            }
        }
    }
</script>
@endpush

