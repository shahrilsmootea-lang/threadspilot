<?php

namespace App\Livewire\Pricing;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PricingPage extends Component
{
    public function render()
    {
        return view('livewire.pricing.pricing-page');
    }
}
