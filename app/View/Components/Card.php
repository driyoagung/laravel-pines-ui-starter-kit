<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Card extends Component
{
    public string $title;
    public string $description;
    public string $image;
    public string $imageAlt;
    public string $buttonText;
    public string $buttonVariant;
    public string $class;
    public string $width;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $title = '',
        string $description = '',
        string $image = '',
        string $imageAlt = '',
        string $buttonText = 'View Details',
        string $buttonVariant = 'dark',
        string $class = '',
        string $width = '380px'
    ) {
        $this->title = $title;
        $this->description = $description;
        $this->image = $image;
        $this->imageAlt = $imageAlt;
        $this->buttonText = $buttonText;
        $this->buttonVariant = $buttonVariant;
        $this->class = $class;
        $this->width = $width;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.card');
    }
}