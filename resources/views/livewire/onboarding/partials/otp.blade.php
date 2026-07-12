<div class="pt-[34px] px-7 pb-7 text-center">
    <div class="w-[52px] h-[52px] rounded-full bg-biru-tint flex items-center justify-center mx-auto mb-[18px]">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M4 6H20V18H4V6Z" stroke="#185FA5" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 7L12 13L20 7" stroke="#185FA5" stroke-width="1.8" stroke-linejoin="round"/></svg>
    </div>
    <div class="text-[19px] font-extrabold text-teks-gelap mb-[6px]">Sahkan Email Anda</div>
    <div class="text-[13px] text-teks-sekunder mb-[26px] leading-[1.5]">
        Kod 6-digit dah dihantar ke<br>
        <span class="font-semibold text-teks-label">{{ $email }}</span>
    </div>

    @php $activeIndex = array_search('', $otpDigits, true); @endphp
    <div class="flex gap-[9px] justify-center mb-[22px]">
        @foreach ($otpDigits as $i => $digit)
            <div class="w-11 h-[52px] rounded-btn {{ $i === $activeIndex ? 'border-2 border-biru-utama' : 'border-[1.5px] border-border' }} flex items-center justify-center text-[19px] font-bold text-teks-gelap">
                {{ $digit }}
            </div>
        @endforeach
    </div>

    <button type="button" wire:click="goToStep('threads')" class="w-full bg-biru-utama text-white text-center py-[13px] rounded-btn text-[14.5px] font-bold">
        Sahkan &amp; Teruskan
    </button>
    <div class="text-xs text-teks-muted mt-4">
        Tak terima kod? <span class="text-biru-utama font-semibold">Hantar semula (00:47)</span>
    </div>
</div>
