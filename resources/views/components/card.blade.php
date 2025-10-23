<div {{ $attributes->merge(['class' => 'rounded-lg overflow-hidden border border-neutral-200/60 bg-white text-neutral-700 shadow-sm ' . $class]) }}
    style="width: {{ $width }}">
    @if ($image)
        <div class="relative">
            <img src="{{ $image }}" alt="{{ $imageAlt }}" class="w-full h-auto" />
        </div>
    @endif

    <div class="p-7">
        @if ($title)
            <h2 class="mb-2 text-lg font-bold leading-none tracking-tight">{{ $title }}</h2>
        @endif

        @if ($description)
            <p class="mb-5 text-neutral-500">{{ $description }}</p>
        @endif

        {{ $slot }}

        @if ($buttonText && !$slot->isNotEmpty())
            <x-button :variant="$buttonVariant" class="w-full">
                {{ $buttonText }}
            </x-button>
        @endif
    </div>
</div>
