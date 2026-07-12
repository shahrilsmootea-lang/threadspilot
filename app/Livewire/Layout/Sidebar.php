<?php

namespace App\Livewire\Layout;

use Livewire\Component;

class Sidebar extends Component
{
    /**
     * Definisi item navigasi sidebar. Padanan literal dengan Sidebar.dc.html:
     * nav "Akaun" menghala ke skrin Harga/Subscription, "Tetapan" ke Settings.
     */
    protected function navItems(): array
    {
        return [
            ['key' => 'home', 'label' => 'Home', 'route' => 'dashboard'],
            ['key' => 'buat-post', 'label' => 'Buat Post', 'route' => 'buat-post'],
            ['key' => 'kalendar', 'label' => 'Kalendar', 'route' => 'kalendar'],
            ['key' => 'tetapan', 'label' => 'Tetapan', 'route' => 'tetapan'],
            ['key' => 'akaun', 'label' => 'Akaun', 'route' => 'harga'],
        ];
    }

    public function render()
    {
        // TODO(Phase 6): tarik plan sebenar dari relationship subscription->plan bila jadual sedia.
        return view('livewire.layout.sidebar', [
            'navItems' => $this->navItems(),
            'planLabel' => 'Pro',
            'planNote' => '18 hari baki bulan ini',
        ]);
    }
}
