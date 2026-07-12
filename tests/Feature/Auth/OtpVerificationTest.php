<?php

use App\Livewire\Onboarding\AuthWizard;
use App\Models\Consent;
use App\Models\EmailOtp;
use App\Models\User;
use App\Notifications\OtpCodeNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

test('registering creates a user, records consent, and sends an otp', function () {
    Notification::fake();

    Livewire::test(AuthWizard::class)
        ->set('authTab', 'daftar')
        ->set('email', 'baru@example.com')
        ->set('password', 'RahsiaKukuh123!')
        ->set('consentAccepted', true)
        ->call('register')
        ->assertSet('step', 'otp');

    $user = User::where('email', 'baru@example.com')->first();

    expect($user)->not->toBeNull();
    expect($user->email_verified_at)->toBeNull();
    expect($user->referral_code)->not->toBeEmpty();
    expect(Consent::where('user_id', $user->id)->count())->toBe(2);
    expect(EmailOtp::where('user_id', $user->id)->count())->toBe(1);

    Notification::assertSentTo($user, OtpCodeNotification::class);
});

test('registration requires consent to be accepted', function () {
    Livewire::test(AuthWizard::class)
        ->set('authTab', 'daftar')
        ->set('email', 'takconsent@example.com')
        ->set('password', 'RahsiaKukuh123!')
        ->set('consentAccepted', false)
        ->call('register')
        ->assertHasErrors(['consentAccepted']);

    expect(User::where('email', 'takconsent@example.com')->exists())->toBeFalse();
});

test('correct otp code verifies the user and advances to the threads step', function () {
    $user = User::factory()->unverified()->create();
    $this->actingAs($user);

    $code = app(App\Services\Auth\OtpService::class)->generate($user);

    Livewire::test(AuthWizard::class)
        ->assertSet('step', 'otp')
        ->set('otpDigits', str_split($code))
        ->call('verifyOtp')
        ->assertSet('step', 'threads')
        ->assertHasNoErrors();

    expect($user->fresh()->email_verified_at)->not->toBeNull();
});

test('wrong otp code fails verification and does not advance the step', function () {
    $user = User::factory()->unverified()->create();
    $this->actingAs($user);

    app(App\Services\Auth\OtpService::class)->generate($user);

    Livewire::test(AuthWizard::class)
        ->set('otpDigits', str_split('000000'))
        ->call('verifyOtp')
        ->assertSet('step', 'otp')
        ->assertHasErrors(['otp']);

    expect($user->fresh()->email_verified_at)->toBeNull();
});

test('resend respects the cooldown window', function () {
    $user = User::factory()->unverified()->create();
    $this->actingAs($user);

    app(App\Services\Auth\OtpService::class)->generate($user);
    $countBefore = EmailOtp::where('user_id', $user->id)->count();

    Livewire::test(AuthWizard::class)
        ->call('resendOtp');

    // Masih dalam tempoh cooldown 60 saat — tiada OTP baru dijana.
    expect(EmailOtp::where('user_id', $user->id)->count())->toBe($countBefore);
});

test('invalid login credentials show an error on the email field', function () {
    User::factory()->create(['email' => 'exists@example.com', 'password' => bcrypt('correct-password')]);

    Livewire::test(AuthWizard::class)
        ->set('authTab', 'masuk')
        ->set('email', 'exists@example.com')
        ->set('password', 'wrong-password')
        ->call('login')
        ->assertHasErrors(['email']);
});

test('login with correct credentials for a verified user redirects to dashboard', function () {
    $user = User::factory()->create(['email' => 'verified@example.com', 'password' => bcrypt('correct-password')]);

    Livewire::test(AuthWizard::class)
        ->set('authTab', 'masuk')
        ->set('email', 'verified@example.com')
        ->set('password', 'correct-password')
        ->call('login')
        ->assertRedirect(route('dashboard', absolute: false));
});

test('login for an unverified user routes to the otp step instead of dashboard', function () {
    $user = User::factory()->unverified()->create(['email' => 'notverified@example.com', 'password' => bcrypt('correct-password')]);

    Livewire::test(AuthWizard::class)
        ->set('authTab', 'masuk')
        ->set('email', 'notverified@example.com')
        ->set('password', 'correct-password')
        ->call('login')
        ->assertSet('step', 'otp');
});
