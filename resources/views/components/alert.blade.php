<div x-data="{ show: true }" x-show="show" x-transition
    class="relative w-full rounded-lg border border-transparent {{ $bgColor() }} p-4 [&>svg]:absolute [&>svg]:text-foreground [&>svg]:left-4 [&>svg]:top-4 [&>svg+div]:translate-y-[-3px] [&:has(svg)]:pl-11 text-white {{ $class }}"
    role="alert">
    @if ($dismissible)
        <button @click="show = false" class="absolute right-3 top-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    @endif

    <svg class="w-5 h-5 -translate-y-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
        stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon() }}" />
    </svg>

    @if ($title)
        <h5 class="mb-1 font-medium leading-none tracking-tight">{{ $title }}</h5>
    @endif

    <div class="text-sm opacity-80">
        @if ($message)
            {{ $message }}
        @else
            {{ $slot }}
        @endif
    </div>
</div>
