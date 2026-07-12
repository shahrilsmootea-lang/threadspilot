<?php

namespace App\Livewire\Onboarding;

use App\Livewire\Forms\LoginForm;
use App\Models\Consent;
use App\Models\Niche;
use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class AuthWizard extends Component
{
    /** auth | otp | threads | niche */
    public string $step = 'auth';

    /** masuk | daftar */
    public string $authTab = 'daftar';

    public LoginForm $form;

    public string $email = '';

    public string $password = '';

    public bool $consentAccepted = false;

    public array $otpDigits = ['', '', '', '', '', ''];

    public array $selectedNiches = [];

    public int $resendCooldown = 0;

    public ?string $referralCodeUsed = null;

    public function mount(): void
    {
        if (Auth::check()) {
            if (Auth::user()->hasVerifiedEmail()) {
                $this->redirect(route('dashboard', absolute: false), navigate: true);

                return;
            }

            $this->step = 'otp';
            $this->email = Auth::user()->email;
            $this->resendCooldown = app(OtpService::class)->secondsUntilResendAllowed(Auth::user());

            return;
        }

        $this->referralCodeUsed = request()->query('ref');
    }

    protected function niches(): array
    {
        return Niche::orderBy('sort_order')->get()
            ->map(fn (Niche $n) => ['key' => $n->slug, 'label' => $n->name_ms])
            ->all();
    }

    protected function connectedAccounts(): array
    {
        if (! Auth::check()) {
            return [];
        }

        return Auth::user()->threadsAccounts()->where('status', 'connected')->get()
            ->map(fn ($acc) => [
                'handle' => $acc->username,
                'initial' => mb_strtoupper(mb_substr(ltrim($acc->username, '@'), 0, 1)),
                'color' => $acc->avatar_color ?? '#185FA5',
            ])
            ->all();
    }

    public function setAuthTab(string $tab): void
    {
        $this->authTab = $tab;
        $this->resetErrorBag();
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

    public function finishOnboarding(): void
    {
        $niches = Niche::whereIn('slug', $this->selectedNiches)->pluck('id');

        Auth::user()->niches()->sync($niches);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }

    public function register(): void
    {
        $this->rateLimitAttempt('register');

        $validated = $this->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', Password::defaults()],
            'consentAccepted' => ['accepted'],
        ], [
            'consentAccepted.accepted' => 'Sila bersetuju dengan Terma & Privasi untuk teruskan.',
        ]);

        $name = Str::title(str_replace(['.', '_', '-'], ' ', Str::before($validated['email'], '@')));

        $referrer = $this->referralCodeUsed
            ? User::where('referral_code', $this->referralCodeUsed)->first()
            : null;

        $user = User::create([
            'name' => $name,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'referred_by_user_id' => $referrer?->id,
        ]);

        Consent::create([
            'user_id' => $user->id,
            'type' => 'terms',
            'version' => '1.0',
            'accepted_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        Consent::create([
            'user_id' => $user->id,
            'type' => 'privacy',
            'version' => '1.0',
            'accepted_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        Auth::login($user);

        $this->email = $user->email;
        app(OtpService::class)->generate($user);
        $this->resendCooldown = OtpService::RESEND_COOLDOWN_SECONDS;
        $this->step = 'otp';
    }

    public function login(): void
    {
        $this->form->email = $this->email;
        $this->form->password = $this->password;

        try {
            $this->form->authenticate();
        } catch (ValidationException $e) {
            // LoginForm menaikkan ralat di bawah kunci 'form.email' (untuk komponen Breeze asal) —
            // petakan semula ke 'email' supaya @error('email') dalam view kita berfungsi.
            $this->addError('email', $e->validator->errors()->first('form.email'));

            return;
        }

        $user = Auth::user();

        if (! $user->hasVerifiedEmail()) {
            app(OtpService::class)->generate($user);
            $this->resendCooldown = OtpService::RESEND_COOLDOWN_SECONDS;
            $this->step = 'otp';

            return;
        }

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }

    public function verifyOtp(): void
    {
        $code = implode('', $this->otpDigits);

        if (strlen($code) !== 6) {
            $this->addError('otp', 'Sila masukkan 6-digit kod penuh.');

            return;
        }

        $verified = app(OtpService::class)->verify(Auth::user(), $code);

        if (! $verified) {
            $this->addError('otp', 'Kod tidak sah atau telah tamat tempoh.');
            $this->otpDigits = ['', '', '', '', '', ''];

            return;
        }

        Auth::user()->forceFill(['email_verified_at' => now()])->save();

        $this->step = 'threads';
    }

    public function resendOtp(): void
    {
        $this->resendCooldown = app(OtpService::class)->secondsUntilResendAllowed(Auth::user());

        if ($this->resendCooldown > 0) {
            return;
        }

        app(OtpService::class)->generate(Auth::user());
        $this->resendCooldown = OtpService::RESEND_COOLDOWN_SECONDS;
        $this->otpDigits = ['', '', '', '', '', ''];
    }

    protected function rateLimitAttempt(string $action): void
    {
        $key = Str::transliterate(Str::lower($action.'|'.request()->ip()));

        if (RateLimiter::tooManyAttempts($key, 10)) {
            $seconds = RateLimiter::availableIn($key);
            $this->addError('email', "Terlalu banyak percubaan. Cuba lagi dalam {$seconds} saat.");

            return;
        }

        RateLimiter::hit($key, 3600);
    }

    public function render()
    {
        return view('livewire.onboarding.auth-wizard', [
            'connectedAccounts' => $this->connectedAccounts(),
            'niches' => $this->niches(),
        ]);
    }
}
