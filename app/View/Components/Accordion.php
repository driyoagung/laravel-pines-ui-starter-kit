<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Accordion extends Component
{
    public string $width;
    public string $class;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $width = 'max-w-md',
        string $class = ''
    ) {
        $this->width = $width;
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.accordion');
    }
}