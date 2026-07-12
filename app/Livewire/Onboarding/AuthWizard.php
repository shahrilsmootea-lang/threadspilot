<?php

namespace App\Livewire\Onboarding;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class AuthWizard extends Component
{
    /** auth | otp | threads | niche */
    public string $step = 'auth';

    /** masuk | daftar */
    public string $authTab = 'daftar';

    public string $email = 'aisyah.sells@gmail.com';

    public string $password = '';

    public array $otpDigits = ['4', '8', '2', '', '', ''];

    public array $selectedNiches = ['fesyen', 'bisnes'];

    // TODO(Phase 5): ganti dengan data akaun Threads sebenar dari jadual threads_accounts.
    protected function connectedAccounts(): array
    {
        return [
            ['handle' => '@aisyah.sells', 'initial' => 'A', 'color' => '#185FA5'],
            ['handle' => '@aisyahaffiliate', 'initial' => 'A', 'color' => '#FAC775'],
        ];
    }

    protected function niches(): array
    {
        return [
            ['key' => 'fesyen', 'label' => 'Fesyen'],
            ['key' => 'kecantikan', 'label' => 'Kecantikan'],
            ['key' => 'makanan', 'label' => 'Makanan'],
            ['key' => 'gadget', 'label' => 'Gadget'],
            ['key' => 'kesihatan', 'label' => 'Kesihatan'],
            ['key' => 'parenting', 'label' => 'Parenting'],
            ['key' => 'bisnes', 'label' => 'Bisnes'],
            ['key' => 'travel', 'label' => 'Travel'],
        ];
    }

    public function setAuthTab(string $tab): void
    {
        $this->authTab = $tab;
    }

    public function goToStep(string $step): void
    {
        $this->step = $step;
    }

    public function toggleNiche(string $key): void
    {
        if (in_array($key, $this->selectedNiches, true)) {
            $this->selectedNiches = array_values(array_diff($this->selectedNiches, [$key]));
        } else {
            $this->selectedNiches[] = $key;
        }
    }

    public function render()
    {
        return view('livewire.onboarding.auth-wizard', [
            'connectedAccounts' => $this->connectedAccounts(),
            'niches' => $this->niches(),
        ]);
    }
}
