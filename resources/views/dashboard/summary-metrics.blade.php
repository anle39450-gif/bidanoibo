<dl class="grid grid-cols-2 gap-2.5 px-4 py-3 sm:px-5 {{ $columns ?? '' }}">
    @foreach($metrics as [$label, $value, $iconColor, $valueColor, $icon, $highlight])
        <div @class([
            'relative min-w-0 rounded-xl border px-3 py-3 sm:px-3.5',
            'border-amber-200 bg-amber-50' => $highlight,
            'border-gray-100 bg-gray-50/80' => !$highlight,
        ])>
            <dt class="text-xs leading-4 font-semibold text-gray-700">
                <span class="mb-2 grid size-8 place-items-center rounded-lg {{ $iconColor }}" aria-hidden="true">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                    </svg>
                </span>
                {{ $label }}
            </dt>
            <dd class="mt-0.5 text-2xl leading-none font-bold tracking-tight tabular-nums sm:text-3xl {{ $valueColor }}">{{ $value }}</dd>
        </div>
    @endforeach
</dl>
