<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ContextMenuItem extends Component
{
    public string $label;
    public ?string $shortcut;
    public bool $disabled;
    public bool $hasSubmenu;
    public string $class;

    public function __construct(
        string $label = '',
        ?string $shortcut = null,
        bool $disabled = false,
        bool $hasSubmenu = false,
        string $class = ''
    ) {
        $this->label = $label;
        $this->shortcut = $shortcut;
        $this->disabled = $disabled;
        $this->hasSubmenu = $hasSubmenu;
        $this->class = $class;
    }

    public function render(): View|Closure|string
    {
        return view('components.context-menu-item');
    }
}