<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Checkbox extends Component
{
    public string $id;
    public string $label;
    public string $description;
    public bool $checked;
    public bool $disabled;
    public string $value;
    public string $class;
    public array $items;

    public function __construct(
        string $id = '',
        string $label = '',
        string $description = '',
        bool $checked = false,
        bool $disabled = false,
        string $value = '',
        string $class = '',
        array $items = []
    ) {
        $this->id = $id;
        $this->label = $label;
        $this->description = $description;
        $this->checked = $checked;
        $this->disabled = $disabled;
        $this->value = $value;
        $this->class = $class;
        $this->items = $items;
    }

    public function render(): View|Closure|string
    {
        return view('components.checkbox');
    }

    public function baseClass(): string
    {
        return 'inline-flex items-center justify-between w-full p-5 bg-white border-2 rounded-lg cursor-pointer group border-neutral-200/70 text-neutral-600 peer-checked:border-blue-600 peer-checked:text-neutral-900 peer-checked:bg-blue-50/50 hover:text-neutral-900';
    }
}