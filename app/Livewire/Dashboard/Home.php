<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Home extends Component
{
    // TODO(Phase 6): ganti semua data contoh di bawah dengan data sebenar dari DB.
    protected function statCards(): array
    {
        return [
            ['label' => 'Post Dijadual', 'value' => '12', 'note' => '↑ 4 minggu ini', 'noteColor' => 'text-hijau', 'highlight' => false],
            ['label' => 'Post Diterbitkan', 'value' => '84', 'note' => 'Sejak Jan 2026', 'noteColor' => 'text-teks-muted', 'highlight' => false],
            ['label' => 'Plan Semasa', 'value' => 'Pro', 'note' => '150 post/bulan', 'noteColor' => 'text-biru-utama', 'highlight' => true],
            ['label' => 'Hari Baki Langganan', 'value' => '18', 'unit' => 'hari', 'note' => 'Renew 30 Jul 2026', 'noteColor' => 'text-warning', 'highlight' => false],
        ];
    }

    protected function chartBars(): array
    {
        return [
            ['label' => 'Isn', 'height' => 48, 'peak' => false],
            ['label' => 'Sel', 'height' => 66, 'peak' => false],
            ['label' => 'Rab', 'height' => 58, 'peak' => false],
            ['label' => 'Kha', 'height' => 84, 'peak' => true],
            ['label' => 'Jum', 'height' => 96, 'peak' => true],
            ['label' => 'Sab', 'height' => 70, 'peak' => false],
            ['label' => 'Aha', 'height' => 52, 'peak' => false],
        ];
    }

    protected function upcomingPosts(): array
    {
        return [
            ['title' => 'Promo Raya Serum Glow — Auto Post', 'time' => 'Esok, 8:00 PG', 'color' => 'bg-biru-utama'],
            ['title' => 'Hook: "Rugi kalau tak cuba ni"', 'time' => '14 Jul, 2:00 PTG', 'color' => 'bg-kuning'],
            ['title' => 'Testimoni Customer #47', 'time' => '16 Jul, 8:00 PG', 'color' => 'bg-biru-utama'],
            ['title' => 'Draf: Flash Sale Weekend', 'time' => '18 Jul, 6:00 PTG', 'color' => 'bg-kuning'],
        ];
    }

    public function render()
    {
        return view('livewire.dashboard.home', [
            'userName' => explode(' ', Auth::user()?->name ?? 'Aisyah Zulkifli')[0],
            'statCards' => $this->statCards(),
            'chartBars' => $this->chartBars(),
            'upcomingPosts' => $this->upcomingPosts(),
        ]);
    }
}
