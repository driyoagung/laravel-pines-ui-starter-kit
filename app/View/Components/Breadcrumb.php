<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Breadcrumb extends Component
{
    public array $items;
    public string $class;

    /**
     * Create a new component instance.
     */
    public function __construct(
        array $items = [],
        string $class = ''
    ) {
        $this->items = $items;
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.breadcrumb');
    }
}