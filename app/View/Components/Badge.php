<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Badge extends Component
{
    public string $variant;
    public bool $withDot;
    public string $class;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $variant = 'blue',
        bool $withDot = true,
        string $class = ''
    ) {
        $this->variant = $variant;
        $this->withDot = $withDot;
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.badge');
    }

    public function textColor(): string
    {
        return match ($this->variant) {
            'gray' => 'text-gray-500',
            'red' => 'text-red-500',
            'green' => 'text-green-500',
            'yellow' => 'text-yellow-500',
            'indigo' => 'text-indigo-500',
            'purple' => 'text-purple-500',
            'pink' => 'text-pink-500',
            default => 'text-blue-500'
        };
    }

    public function dotColor(): string
    {
        return match ($this->variant) {
            'gray' => 'bg-gray-500',
            'red' => 'bg-red-500',
            'green' => 'bg-green-500',
            'yellow' => 'bg-yellow-500',
            'indigo' => 'bg-indigo-500',
            'purple' => 'bg-purple-500',
            'pink' => 'bg-pink-500',
            default => 'bg-blue-500'
        };
    }
}