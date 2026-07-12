<?php

namespace App\Livewire\Settings;

use App\Models\CaptionTemplate;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class SettingsPage extends Component
{
    public bool $showTemplateForm = false;

    public string $newTemplateName = '';

    public string $newTemplateBody = '';

    public function showNewTemplateForm(): void
    {
        $this->showTemplateForm = true;
    }

    public function saveTemplate(): void
    {
        $validated = $this->validate([
            'newTemplateName' => ['required', 'string', 'max:100'],
            'newTemplateBody' => ['required', 'string', 'max:1000'],
        ]);

        Auth::user()->captionTemplates()->create([
            'name' => $validated['newTemplateName'],
            'body' => $validated['newTemplateBody'],
        ]);

        $this->reset(['showTemplateForm', 'newTemplateName', 'newTemplateBody']);
        session()->flash('status', 'Template disimpan.');
    }

    public function deleteTemplate(int $templateId): void
    {
        $template = CaptionTemplate::where('id', $templateId)->where('user_id', Auth::id())->first();
        $template?->delete();
    }

    public function useTemplate(int $templateId): void
    {
        $template = CaptionTemplate::where('id', $templateId)->where('user_id', Auth::id())->first();

        if (! $template) {
            return;
        }

        session(['use_caption_template' => $template->body]);
        $this->redirect(route('buat-post', absolute: false), navigate: true);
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
            'savedTemplates' => $user?->captionTemplates()->latest()->get() ?? collect(),
            'referralCode' => $user?->referral_code ?? '—',
            'referralCreditsCents' => $user?->referralCredits()->sum('amount_cents') ?? 0,
            'referralCount' => $user?->referralsMade()->where('status', 'credited')->count() ?? 0,
            'subscription' => $subscription,
        ]);
    }
}
