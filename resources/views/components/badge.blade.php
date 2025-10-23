<span
    class="bg-transparent {{ $textColor() }} border border-neutral-300 flex items-center text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $class }}">
    @if ($withDot)
        <span class="block w-1.5 h-1.5 -ml-0.5 mr-1 {{ $dotColor() }} rounded-full"></span>
    @endif
    <span>{{ $slot }}</span>
</span>
