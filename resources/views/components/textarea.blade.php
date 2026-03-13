@props([
    'label' => null,
    'name' => null,
    'placeholder' => '',
    'required' => false,
    'error' => null,
    'hint' => null,
    'value' => null,
    'rows' => 3,
])

<div {{ $attributes->only('class')->merge(['class' => '']) }}>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-surface-700 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-400">*</span>
            @endif
        </label>
    @endif
    <textarea @if($name) name="{{ $name }}" id="{{ $name }}" @endif placeholder="{{ $placeholder }}"
        @if ($required) required @endif {{ $attributes->except('class') }}
        rows="{{ $rows }}"
        class="w-full rounded-lg border {{ $error ? 'border-red-300 focus:ring-red-500/30 focus:border-red-400' : 'border-surface-300 focus:ring-primary-500/30 focus:border-primary-400' }} bg-white px-3 py-2.5 text-sm text-surface-800 placeholder-surface-400 transition-all duration-200 focus:outline-none focus:ring-2 resize-none">{{ old($name, $value) }}</textarea>
    @if ($error)
        <p class="mt-1 text-xs text-red-500">{{ $error }}</p>
    @elseif($hint)
        <p class="mt-1 text-xs text-surface-400">{{ $hint }}</p>
    @endif
</div>
