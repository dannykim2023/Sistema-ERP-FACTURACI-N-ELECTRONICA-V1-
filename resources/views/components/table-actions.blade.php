@props([
    'actions' => [],
])

<div class="flex items-center justify-end gap-1">
    @foreach($actions as $action)
    @if(isset($action['divider']))
    <div class="w-px h-4 bg-surface-200 mx-1"></div>
    @else
    <a href="{{ $action['href'] ?? '#' }}"
        class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:{{ $action['color'] ?? 'text-primary-500' }} transition-colors cursor-pointer"
        title="{{ $action['label'] ?? '' }}"
        @if(isset($action['click']))
        @click="{{ $action['click'] }}"
        @endif
        @if(isset($action['modal']))
        x-data x-on:click="$dispatch('open-modal-{{ $action['modal'] }}')"
        @endif
        >
        @if(isset($action['icon']))
        <x-icon :name="$action['icon']" class="w-4 h-4" />
        @else
        {{ $action['label'] ?? '' }}
        @endif
    </a>
    @endif
    @endforeach
</div>
