<div {{ $attributes->merge(['class' => 'space-y-4 ' . $class]) }}>
    @if ($label && !$slot->isEmpty())
        <p class="text-sm font-medium text-center text-neutral-500">{{ $label }}</p>
    @elseif ($slot->isNotEmpty())
        {{ $slot }}
    @endif

    @if (isset($items) && $items)
        @foreach ($items as $item)
            <div class="relative">
                <input type="checkbox"
                    id="{{ $item['id'] ?? $loop->index }}"
                    value="{{ $item['value'] ?? '' }}"
                    @if ($item['checked'] ?? false) checked @endif
                    @if ($item['disabled'] ?? false) disabled @endif
                    class="hidden peer"
                    required>
                <label for="{{ $item['id'] ?? $loop->index }}" class="{{ $baseClass() }}">
                    <div class="flex items-center space-x-5">
                        @if (isset($item['icon']))
                            <div class="w-16 h-auto">{!! $item['icon'] !!}</div>
                        @endif
                        <div class="flex flex-col justify-start">
                            @if (isset($item['title']))
                                <div class="w-full text-lg font-semibold">{{ $item['title'] }}</div>
                            @endif
                            @if (isset($item['description']))
                                <div class="w-full text-sm opacity-60">{{ $item['description'] }}</div>
                            @endif
                        </div>
                    </div>
                </label>
            </div>
        @endforeach
    @endif
</div>