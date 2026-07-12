<div class="pt-[34px] px-7 pb-7 text-center">
    <div class="w-[52px] h-[52px] rounded-full bg-biru-tint flex items-center justify-center mx-auto mb-[18px]">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M4 6H20V18H4V6Z" stroke="#185FA5" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 7L12 13L20 7" stroke="#185FA5" stroke-width="1.8" stroke-linejoin="round"/></svg>
    </div>
    <div class="text-[19px] font-extrabold text-teks-gelap mb-[6px]">Sahkan Email Anda</div>
    <div class="text-[13px] text-teks-sekunder mb-[26px] leading-[1.5]">
        Kod 6-digit dah dihantar ke<br>
        <span class="font-semibold text-teks-label">{{ $email }}</span>
    </div>

    <div class="flex gap-[9px] justify-center mb-[22px]" x-data>
        @foreach ($otpDigits as $i => $digit)
            <input
                type="text"
                inputmode="numeric"
                maxlength="1"
                wire:model="otpDigits.{{ $i }}"
                x-on:input="if ($el.value) { const next = $el.parentElement.children[{{ $i }} + 1]; if (next) next.focus(); }"
                x-on:keydown.backspace="if (!$el.value) { const prev = $el.parentElement.children[{{ $i }} - 1]; if (prev) prev.focus(); }"
                class="w-11 h-[52px] rounded-btn border-[1.5px] border-border focus:border-2 focus:border-biru-utama text-center text-[19px] font-bold text-teks-gelap outline-none"
            />
        @endforeach
    </div>
    @error('otp') <div class="text-[11.5px] text-red-600 mb-3">{{ $message }}</div> @enderror

    <button type="button" wire:click="verifyOtp" class="w-full bg-biru-utama text-white text-center py-[13px] rounded-btn text-[14.5px] font-bold">
        Sahkan &amp; Teruskan
    </button>

    <div class="text-xs text-teks-muted mt-4" x-data="{ seconds: {{ $resendCooldown }} }" x-init="const t = setInterval(() => { if (seconds > 0) seconds--; else clearInterval(t); }, 1000)">
        <template x-if="seconds > 0">
            <span>Tak terima kod? <span x-text="'Hantar semula (' + String(Math.floor(seconds/60)).padStart(2,'0') + ':' + String(seconds%60).padStart(2,'0') + ')'"></span></span>
        </template>
        <template x-if="seconds === 0">
            <span>Tak terima kod?
                <button type="button" wire:click="resendOtp" class="text-biru-utama font-semibold">Hantar semula</button>
            </span>
        </template>
    </div>
</div>
