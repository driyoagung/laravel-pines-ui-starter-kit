<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    public string $type;
    public string $variant;
    public string $size;
    public bool $disabled;
    public string $class;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $type = 'button',
        string $variant = 'default',
        string $size = 'medium',
        bool $disabled = false,
        string $class = ''
    ) {
        $this->type = $type;
        $this->variant = $variant;
        $this->size = $size;
        $this->disabled = $disabled;
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.button');
    }

    public function baseClass(): string
    {
        return 'inline-flex items-center justify-center font-medium tracking-wide transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:shadow-outline disabled:opacity-50 disabled:pointer-events-none';
    }

    public function sizeClass(): string
    {
        return match ($this->size) {
            'small' => 'px-3 py-1.5 text-xs',
            'large' => 'px-6 py-3 text-base',
            default => 'px-4 py-2 text-sm'
        };
    }

    public function variantClass(): string
    {
        return match ($this->variant) {
            'primary' => 'text-white bg-blue-600 hover:bg-blue-700 focus:ring-blue-700 rounded-md',
            'secondary' => 'bg-white border text-neutral-500 hover:text-neutral-700 border-neutral-200/70 hover:bg-neutral-100 active:bg-white focus:bg-white focus:ring-neutral-200/60 rounded-md',
            'success' => 'text-white bg-green-600 hover:bg-green-700 focus:ring-green-700 rounded-md',
            'danger' => 'text-white bg-red-600 hover:bg-red-700 focus:ring-red-700 rounded-md',
            'warning' => 'text-white bg-yellow-500 hover:bg-yellow-600 focus:ring-yellow-600 rounded-md',
            'dark' => 'text-white bg-neutral-950 hover:bg-neutral-900 focus:ring-neutral-900 rounded-md',
            default => 'text-white bg-neutral-950 hover:bg-neutral-900 focus:ring-neutral-900 rounded-md'
        };
    }
}