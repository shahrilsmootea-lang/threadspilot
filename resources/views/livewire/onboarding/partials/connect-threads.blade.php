<div class="pt-[26px] px-6 pb-6">
    <div class="text-[19px] font-extrabold text-teks-gelap mb-1">Sambungkan Akaun Threads</div>
    <div class="text-[12.5px] text-teks-sekunder mb-5 leading-[1.5]">
        ThreadPilot perlukan akses untuk auto-post bagi pihak anda.
    </div>

    <a href="{{ route('auth.threads.redirect') }}" class="w-full bg-[#16202B] text-white flex items-center justify-center gap-[9px] py-[13px] rounded-btn text-sm font-bold mb-[22px]">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M17 3H21V7M21 3L13 11" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 13V19C19 20.1 18.1 21 17 21H5C3.9 21 3 20.1 3 19V7C3 5.9 3.9 5 5 5H11" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Login ke Threads
    </a>

    <div class="text-[11.5px] font-bold text-teks-muted uppercase tracking-[0.4px] mb-[10px]">Akaun Disambungkan</div>
    @foreach ($connectedAccounts as $acc)
        <div class="flex items-center gap-[11px] p-[11px] rounded-btn border border-border mb-[10px]">
            <div class="w-[34px] h-[34px] rounded-full flex items-center justify-center text-white font-bold text-[13px] shrink-0" style="background:{{ $acc['color'] }}">
                {{ $acc['initial'] }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-[13.5px] font-semibold text-teks-gelap truncate">{{ $acc['handle'] }}</div>
                <div class="flex items-center gap-[5px] mt-[2px]">
                    <div class="w-[6px] h-[6px] rounded-full bg-hijau"></div>
                    <div class="text-[11.5px] text-hijau font-semibold">Tersambung</div>
                </div>
            </div>
        </div>
    @endforeach

    <a href="{{ route('auth.threads.redirect') }}" class="block w-full border-[1.5px] border-dashed border-[#C7CFDA] text-center py-[11px] rounded-btn text-[13px] font-semibold text-biru-utama mt-1">
        + Tambah Akaun
    </a>
    <div class="text-[11.5px] text-teks-muted text-center mt-3">
        Plan Pro anda membenarkan sehingga 3 akaun Threads.
    </div>

    <button type="button" wire:click="goToStep('niche')" class="w-full mt-5 bg-biru-utama text-white text-center py-[13px] rounded-btn text-[14.5px] font-bold">
        Teruskan →
    </button>
</div>
