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

    <div class="text-xl font-extrabold text-teks-gelap mb-1">
        {{ $authTab === 'masuk' ? 'Selamat kembali! 👋' : 'Jom mula, sis/bro! 👋' }}
    </div>
    <div class="text-[13px] text-teks-sekunder mb-[22px] leading-[1.5]">
        {{ $authTab === 'masuk' ? 'Log masuk untuk sambung urus post anda.' : 'Daftar percuma & auto-post Threads dalam 5 minit.' }}
    </div>

    <form wire:submit="{{ $authTab === 'masuk' ? 'login' : 'register' }}">
        <div class="flex flex-col gap-[14px]">
            <div>
                <div class="text-[12.5px] font-semibold text-teks-label mb-[6px]">Email</div>
                <input wire:model="email" type="text" class="w-full box-border px-[14px] py-[11px] rounded-btn border border-border text-[13.5px] font-sans text-teks-gelap" />
                @error('email') <div class="text-[11.5px] text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <div class="text-[12.5px] font-semibold text-teks-label mb-[6px]">Kata Laluan</div>
                <input wire:model="password" type="password" class="w-full box-border px-[14px] py-[11px] rounded-btn border border-border text-[13.5px] font-sans text-teks-gelap" />
                @error('password') <div class="text-[11.5px] text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            @if ($authTab === 'daftar')
                <label class="flex items-start gap-2 text-[11.5px] text-teks-sekunder leading-[1.5] cursor-pointer">
                    <input wire:model="consentAccepted" type="checkbox" class="mt-[3px] rounded border-border text-biru-utama">
                    <span>
                        Saya bersetuju dengan
                        <a href="{{ route('terms') }}" target="_blank" class="text-biru-utama font-semibold underline">Terma</a> &amp;
                        <a href="{{ route('privacy') }}" target="_blank" class="text-biru-utama font-semibold underline">Privasi</a> ThreadPilot.
                    </span>
                </label>
                @error('consentAccepted') <div class="text-[11.5px] text-red-600">{{ $message }}</div> @enderror
            @endif
        </div>

        <button type="submit" class="w-full mt-5 bg-biru-utama text-white text-center py-[13px] rounded-btn text-[14.5px] font-bold">
            {{ $authTab === 'masuk' ? 'Log Masuk' : 'Daftar dengan Email' }}
        </button>
    </form>

    <div class="flex items-center gap-[10px] my-[18px]">
        <div class="flex-1 h-px bg-border"></div>
        <div class="text-xs text-teks-muted">atau</div>
        <div class="flex-1 h-px bg-border"></div>
    </div>

    <a href="{{ route('auth.google.redirect') }}" class="block w-full border border-border text-center py-3 rounded-btn text-sm font-semibold text-teks-label">
        Sambung dengan Google
    </a>

    <div class="text-[11.5px] text-teks-muted text-center mt-[18px] leading-[1.5]">
        Dengan daftar, anda bersetuju dengan
        <a href="{{ route('terms') }}" target="_blank" class="text-biru-utama font-semibold underline">Terma</a> &amp;
        <a href="{{ route('privacy') }}" target="_blank" class="text-biru-utama font-semibold underline">Privasi</a> ThreadPilot.
    </div>
</div>
