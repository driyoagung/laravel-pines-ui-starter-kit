<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CopyToClipboard extends Component
{
    public string $text;
    public string $label;
    public string $copiedText;
    public int $duration;
    public string $class;

    public function __construct(
        string $text = '',
        string $label = 'Copy',
        string $copiedText = 'Copied',
        int $duration = 3000,
        string $class = ''
    ) {
        $this->text = $text;
        $this->label = $label;
        $this->copiedText = $copiedText;
        $this->duration = $duration;
        $this->class = $class;
    }

    public function render(): View|Closure|string
    {
        return view('components.copy-to-clipboard');
    }
}