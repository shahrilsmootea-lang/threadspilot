<?php

namespace App\Livewire\Calendar;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CalendarBoard extends Component
{
    public function render()
    {
        return view('livewire.calendar.calendar-board');
    }
}
