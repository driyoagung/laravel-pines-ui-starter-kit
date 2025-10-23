<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Banner extends Component
{
    public string $type;
    public string $title;
    public string $message;
    public string $image;
    public string $acceptText;
    public string $denyText;
    public int $showAfter;
    public string $class;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $type = 'cookie',
        string $title = 'Cookie Notice',
        string $message = 'We use cookies to make your online experience better.',
        string $image = '',
        string $acceptText = 'Accept All',
        string $denyText = 'Deny All',
        int $showAfter = 300,
        string $class = ''
    ) {
        $this->type = $type;
        $this->title = $title;
        $this->message = $message;
        $this->image = $image;
        $this->acceptText = $acceptText;
        $this->denyText = $denyText;
        $this->showAfter = $showAfter;
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.banner');
    }

    public function defaultImage(): string
    {
        return match ($this->type) {
            'cookie' => 'https://cdn-icons-png.flaticon.com/512/9004/9004938.png',
            'notification' => 'https://cdn-icons-png.flaticon.com/512/3093/3093395.png',
            'promo' => 'https://cdn-icons-png.flaticon.com/512/2721/2721264.png',
            default => $this->image
        };
    }
}