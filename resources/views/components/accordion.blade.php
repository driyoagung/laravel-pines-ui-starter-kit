<div x-data="{
    activeAccordion: '',
    setActiveAccordion(id) {
        this.activeAccordion = (this.activeAccordion == id) ? '' : id
    }
}" class="relative w-full {{ $width }} mx-auto text-xs {{ $class }}">
    {{ $slot }}
</div>
