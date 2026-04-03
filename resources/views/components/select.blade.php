@props([
    'label' => null,
    'name' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Seleccionar...',
    'required' => false,
    'error' => null,
])

<div {{ $attributes->only('class')->merge(['class' => '']) }}>
    @if ($label)
        <label @if($name) for="{{ $name }}" @endif class="block text-sm font-medium text-surface-700 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-400">*</span>
            @endif
        </label>
    @endif
    <select @if($name) name="{{ $name }}" id="{{ $name }}" @endif @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full rounded-lg border ' . ($error ? 'border-red-300 focus:ring-red-500/30' : 'border-surface-300 focus:ring-primary-500/30 focus:border-primary-400') . ' bg-white px-3 py-2.5 text-sm text-surface-800 transition-all duration-200 focus:outline-none focus:ring-2 appearance-none cursor-pointer']) }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" {{ old($name, $selected) == $value ? 'selected' : '' }}>
                {{ $text }}</option>
        @endforeach
        {{ $slot }}
    </select>
    @if ($error)
        <p class="mt-1 text-xs text-red-500">{{ $error }}</p>
    @endif
</div>
