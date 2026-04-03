@props([
    'headers' => [],
    'paginator' => null,
])

<div class="border border-surface-100 rounded-b-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-surface-100 bg-surface-50/50">
                @foreach($headers as $header)
                <th class="text-left px-4 py-3 text-xs font-semibold text-surface-400 uppercase tracking-wider {{ $header['class'] ?? '' }}">
                    {{ $header['label'] }}
                </th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-surface-50">
            {{ $slot }}
        </tbody>
    </table>
    
    @if($paginator)
        <x-pagination :paginator="$paginator" />
    @endif
</div>
