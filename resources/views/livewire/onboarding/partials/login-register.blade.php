<div class="pt-[30px] px-7 pb-7">
    {{-- Tabs --}}
    <div class="flex gap-[22px] border-b border-border mb-[22px]">
        <button type="button" wire:click="setAuthTab('masuk')"
            class="text-sm pb-[10px] {{ $authTab === 'masuk' ? 'font-bold text-biru-utama border-b-2 border-biru-utama' : 'font-semibold text-teks-muted' }}">
            Log Masuk
        </button>
        <button type="button" wire:click="setAuthTab('daftar')"
            class="text-sm pb-[10px] {{ $authTab === 'daftar' ? 'font-bold text-biru-utama border-b-2 border-biru-utama' : 'font-semibold text-teks-muted' }}">
            Daftar
        </button>
    </div>

    <div class="text-xl font-extrabold text-teks-gelap mb-1">Jom mula, sis/bro! 👋</div>
    <div class="text-[13px] text-teks-sekunder mb-[22px] leading-[1.5]">
        Daftar percuma &amp; auto-post Threads dalam 5 minit.
    </div>

    <div class="flex flex-col gap-[14px]">
        <div>
            <div class="text-[12.5px] font-semibold text-teks-label mb-[6px]">Email</div>
            <input wire:model="email" type="text" class="w-full box-border px-[14px] py-[11px] rounded-btn border border-border text-[13.5px] font-sans text-teks-gelap" />
        </div>
        <div>
            <div class="text-[12.5px] font-semibold text-teks-label mb-[6px]">Kata Laluan</div>
            <input wire:model="password" type="password" class="w-full box-border px-[14px] py-[11px] rounded-btn border border-border text-[13.5px] font-sans text-teks-gelap" />
        </div>
    </div>

    <button type="button" wire:click="goToStep('otp')" class="w-full mt-5 bg-biru-utama text-white text-center py-[13px] rounded-btn text-[14.5px] font-bold">
        {{ $authTab === 'masuk' ? 'Log Masuk' : 'Daftar dengan Email' }}
    </button>

    <div class="flex items-center gap-[10px] my-[18px]">
        <div class="flex-1 h-px bg-border"></div>
        <div class="text-xs text-teks-muted">atau</div>
        <div class="flex-1 h-px bg-border"></div>
    </div>

    <button type="button" class="w-full border border-border text-center py-3 rounded-btn text-sm font-semibold text-teks-label">
        Sambung dengan Google
    </button>

    <div class="text-[11.5px] text-teks-muted text-center mt-[18px] leading-[1.5]">
        Dengan daftar, anda bersetuju dengan
        <span class="text-biru-utama font-semibold">Terma</span> &amp;
        <span class="text-biru-utama font-semibold">Privasi</span> ThreadPilot.
    </div>
</div>
