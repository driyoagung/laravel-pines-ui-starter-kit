<div @click="contextMenuOpen=false" class="relative flex cursor-default select-none group items-center rounded px-2 py-1.5 hover:bg-neutral-100 outline-none pl-8 data-[disabled]:opacity-50 data-[disabled]:pointer-events-none {{ $class }}">
    <span>{{ $label }}</span>
    @if ($shortcut)
        <span class="ml-auto text-xs tracking-widest text-neutral-400 group-hover:text-neutral-600">{{ $shortcut }}</span>
    @endif
</div>