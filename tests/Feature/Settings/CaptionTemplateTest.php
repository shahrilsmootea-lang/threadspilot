<?php

use App\Livewire\Settings\SettingsPage;
use App\Models\CaptionTemplate;
use App\Models\User;
use Livewire\Livewire;

test('user can create a caption template', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(SettingsPage::class)
        ->call('showNewTemplateForm')
        ->set('newTemplateName', 'Promo Raya')
        ->set('newTemplateBody', 'Jom serbu jualan Raya kami!')
        ->call('saveTemplate');

    expect(CaptionTemplate::where('user_id', $user->id)->where('name', 'Promo Raya')->exists())->toBeTrue();
});

test('user cannot delete another users template', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $template = CaptionTemplate::create(['user_id' => $owner->id, 'name' => 'Mine', 'body' => 'Body']);

    $this->actingAs($stranger);
    Livewire::test(SettingsPage::class)->call('deleteTemplate', $template->id);

    expect(CaptionTemplate::find($template->id))->not->toBeNull();
});

test('owner can delete their own template', function () {
    $owner = User::factory()->create();
    $template = CaptionTemplate::create(['user_id' => $owner->id, 'name' => 'Mine', 'body' => 'Body']);

    $this->actingAs($owner);
    Livewire::test(SettingsPage::class)->call('deleteTemplate', $template->id);

    expect(CaptionTemplate::find($template->id))->toBeNull();
});

test('using a template hands off the caption body to the generator via session', function () {
    $owner = User::factory()->create();
    $template = CaptionTemplate::create(['user_id' => $owner->id, 'name' => 'Mine', 'body' => 'Caption sedia guna']);

    $this->actingAs($owner);
    Livewire::test(SettingsPage::class)->call('useTemplate', $template->id);

    expect(session('use_caption_template'))->toBe('Caption sedia guna');
});
