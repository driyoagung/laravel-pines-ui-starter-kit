<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ContextMenu extends Component
{
    public array $items;
    public string $class;

    public function __construct(
        array $items = [],
        string $class = ''
    ) {
        $this->items = $items;
        $this->class = $class;
    }

    public function render(): View|Closure|string
    {
        return view('components.context-menu');
    }
}