<button type="{{ $type }}"
    {{ $attributes->merge(['class' => $baseClass() . ' ' . $sizeClass() . ' ' . $variantClass() . ' ' . $class]) }}
    @if ($disabled) disabled @endif>
    {{ $slot }}
</button>
