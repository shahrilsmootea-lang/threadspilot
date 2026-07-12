<?php

namespace App\Livewire\Settings;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class SettingsPage extends Component
{
    // TODO(Phase 6/9/10): ganti data contoh dengan data sebenar (user, subscription, caption_templates, referral).
    protected function savedTemplates(): array
    {
        return [
            ['name' => 'Promo Flash Sale', 'preview' => 'Stock terhad minggu ni je — order sekarang sebelum sold out...'],
            ['name' => 'Testimoni Customer', 'preview' => 'Real cerita dari customer kami yang dah repeat order 5 kali...'],
            ['name' => 'Hard-sell Closing', 'preview' => 'Rugi kalau tak baca ni sampai habis, serious...'],
        ];
    }

    public function render()
    {
        $user = Auth::user();
        $name = $user?->name ?? 'Aisyah Zulkifli';
        $subscription = $user?->subscription;

        return view('livewire.settings.settings-page', [
            'name' => $name,
            'initial' => mb_strtoupper(mb_substr($name, 0, 1)),
            'email' => $user?->email ?? 'aisyah.sells@gmail.com',
            'savedTemplates' => $this->savedTemplates(),
            'referralCode' => $user?->referral_code ?? '—',
            'subscription' => $subscription,
        ]);
    }
}
