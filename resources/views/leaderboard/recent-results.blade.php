@if($results)
    <span class="sr-only">Kết quả gần nhất từ cũ đến mới</span>
    <ul class="inline-flex flex-wrap justify-center gap-1 align-middle">
        @foreach($results as $result)
            <li class="grid h-5 place-items-center rounded text-xs font-semibold {{ ($showLabels ?? false) ? 'px-1.5' : 'w-5' }} {{ $result === 'win' ? 'bg-green-50 text-green-800' : 'bg-primary-soft text-primary' }}"
                title="{{ $result === 'win' ? 'Thắng' : 'Thua' }}">
                @unless($showLabels ?? false)
                    <span aria-hidden="true">{{ $result === 'win' ? 'T' : 'B' }}</span>
                @endunless
                <span @class(['sr-only' => !($showLabels ?? false)])>{{ $result === 'win' ? 'Thắng' : 'Thua' }}</span>
            </li>
        @endforeach
    </ul>
@else
    <span class="text-gray-500">—</span>
@endif
