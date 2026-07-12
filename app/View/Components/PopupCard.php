<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PopupCard extends Component
{
    public function __construct(
        public string $width = 'w-full max-w-[400px]',
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.popup-card');
    }
}
