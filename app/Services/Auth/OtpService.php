<?php

namespace App\Services\Auth;

use App\Models\EmailOtp;
use App\Models\User;
use App\Notifications\OtpCodeNotification;

class OtpService
{
    public const EXPIRY_MINUTES = 10;

    public const RESEND_COOLDOWN_SECONDS = 60;

    public const MAX_ATTEMPTS = 5;

    public function generate(User $user, string $purpose = 'register'): string
    {
        // Hanya satu OTP aktif pada satu masa bagi setiap tujuan — batalkan yang lama bila jana baru.
        EmailOtp::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        $code = (string) random_int(100000, 999999);

        EmailOtp::create([
            'user_id' => $user->id,
            'code_hash' => hash('sha256', $code),
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
            'ip_address' => request()->ip(),
        ]);

        $user->notify(new OtpCodeNotification($code));

        return $code;
    }

    public function verify(User $user, string $code, string $purpose = 'register'): bool
    {
        $otp = EmailOtp::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $otp || $otp->expires_at->isPast() || $otp->attempts >= self::MAX_ATTEMPTS) {
            return false;
        }

        $otp->increment('attempts');

        if (! hash_equals($otp->code_hash, hash('sha256', $code))) {
            return false;
        }

        $otp->update(['consumed_at' => now()]);

        return true;
    }

    public function secondsUntilResendAllowed(User $user, string $purpose = 'register'): int
    {
        $last = EmailOtp::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->latest()
            ->first();

        if (! $last) {
            return 0;
        }

        $elapsed = $last->created_at->diffInSeconds(now());

        return max(0, self::RESEND_COOLDOWN_SECONDS - $elapsed);
    }
}
