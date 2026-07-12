<?php

namespace App\Livewire\Generator;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CopywritingGenerator extends Component
{
    public function render()
    {
        return view('livewire.generator.copywriting-generator');
    }
}
