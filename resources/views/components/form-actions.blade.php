@props([
    'cancelUrl',
    'submitLabel' => 'Guardar',
    'saveAndCreate' => false,
    'submitAction' => null, // e.g. "submit('save')" or "submit"
])

@php
    $actionSave = $submitAction ? (str_contains($submitAction, '(') ? str_replace('actionType', "'save'", $submitAction) : $submitAction . "('save')") : "submit('save')";
    $actionCreate = $submitAction ? (str_contains($submitAction, '(') ? str_replace('actionType', "'create'", $submitAction) : $submitAction . "('create')") : "submit('create')";
@endphp

<div class="px-6 py-6 border-t border-surface-100 flex justify-end gap-3">
    <a href="{{ $cancelUrl }}" 
       class="px-6 py-3 border border-surface-300 text-surface-600 font-medium rounded-lg hover:bg-surface-50 text-sm transition-colors text-center shadow-sm">
        Cancelar
    </a>

    @if($saveAndCreate)
        <button type="button" 
                @click="{{ $actionCreate }}" 
                :disabled="submitting"
                class="px-6 py-3 bg-white border border-primary-500 text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-colors text-sm flex items-center gap-2 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
            <span>Guardar y Nuevo</span>
        </button>
    @endif

    <button type="button" 
            @click="{{ $actionSave }}" 
            :disabled="submitting"
            class="px-8 py-3 bg-success-500 hover:bg-success-600 text-white font-medium rounded-lg text-sm flex items-center gap-2 shadow-lg shadow-success-500/20 transition-all disabled:opacity-50 disabled:cursor-not-allowed min-w-[120px] justify-center">
        
        <span x-show="!submitting" class="flex items-center gap-2">
            <x-icon name="check-circle" class="w-5 h-5" />
            <span>{{ $submitLabel }}</span>
        </span>
        
        <span x-show="submitting" class="flex items-center gap-2" style="display: none;">
            <x-icon name="arrow-path" class="w-5 h-5 animate-spin" />
            <span>Procesando...</span>
        </span>
    </button>
</div>
