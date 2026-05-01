<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Command extends Component
{
    public array $suggestions;
    public array $settings;
    public string $placeholder;
    public string $class;

    public function __construct(
        array $suggestions = [],
        array $settings = [],
        string $placeholder = 'Type a command or search...',
        string $class = ''
    ) {
        $this->suggestions = $suggestions;
        $this->settings = $settings;
        $this->placeholder = $placeholder;
        $this->class = $class;
    }

    public function render(): View|Closure|string
    {
        return view('components.command');
    }

    public function itemsJson(): string
    {
        return json_encode(array_merge($this->suggestions, $this->settings));
    }
}