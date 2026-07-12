@php
    $lengthOptions = ['Pendek', 'Sederhana', 'Panjang'];
    $toneOptions = ['Santai', 'Hard-sell', 'Lucu', 'Formal'];
    $langOptions = ['BM', 'English', 'Rojak'];
@endphp

<div class="p-6 lg:p-10 flex justify-center">
    <x-popup-card>
        <div class="p-[22px] pb-6">
            {{-- Header --}}
            <div class="flex items-center justify-between mb-[18px]">
                <div class="text-lg font-extrabold text-teks-gelap">Buat Post Baru</div>
                <div class="bg-warning-bg text-warning text-[11px] font-bold px-[10px] py-[5px] rounded-full">✨ AI Powered</div>
            </div>

            @if (session('status'))
                <div class="text-[12.5px] text-hijau font-semibold mb-4">{{ session('status') }}</div>
            @endif

            {{-- Niche --}}
            <div class="text-xs font-bold text-teks-label mb-[6px]">Niche</div>
            <div class="relative mb-4">
                <select wire:model="nicheId" class="w-full appearance-none border border-border rounded-btn px-[13px] py-[11px] text-[13.5px] font-semibold text-teks-gelap font-sans bg-white">
                    @foreach ($niches as $niche)
                        <option value="{{ $niche->id }}">🛍️ {{ $niche->name_ms }}</option>
                    @endforeach
                </select>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="absolute right-[13px] top-1/2 -translate-y-1/2 pointer-events-none"><path d="M6 9L12 15L18 9" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>

            {{-- Panjang Ayat --}}
            <div class="text-xs font-bold text-teks-label mb-[6px]">Panjang Ayat</div>
            <div class="flex gap-[6px] bg-bg-toggle rounded-btn p-1 mb-4">
                @foreach ($lengthOptions as $opt)
                    <button type="button" wire:click="setLength('{{ $opt }}')"
                        class="flex-1 text-center py-2 rounded-lg text-[12.5px] font-semibold
                        {{ $genLength === $opt ? 'bg-biru-utama text-white shadow-[0_2px_6px_rgba(24,95,165,0.3)]' : 'text-teks-sekunder' }}">
                        {{ $opt }}
                    </button>
                @endforeach
            </div>

            {{-- Tone --}}
            <div class="text-xs font-bold text-teks-label mb-[6px]">Tone</div>
            <div class="flex gap-[7px] flex-wrap mb-4">
                @foreach ($toneOptions as $opt)
                    <button type="button" wire:click="setTone('{{ $opt }}')"
                        class="px-[13px] py-2 rounded-full text-[12.5px] font-semibold border-[1.5px]
                        {{ $genTone === $opt ? 'border-biru-utama bg-biru-tint text-biru-utama' : 'border-border text-teks-sekunder' }}">
                        {{ $opt }}
                    </button>
                @endforeach
            </div>

            {{-- Bahasa --}}
            <div class="text-xs font-bold text-teks-label mb-[6px]">Bahasa</div>
            <div class="flex gap-[6px] bg-bg-toggle rounded-btn p-1 mb-[18px]">
                @foreach ($langOptions as $opt)
                    <button type="button" wire:click="setLang('{{ $opt }}')"
                        class="flex-1 text-center py-2 rounded-lg text-[12.5px] font-semibold
                        {{ $genLang === $opt ? 'bg-biru-utama text-white shadow-[0_2px_6px_rgba(24,95,165,0.3)]' : 'text-teks-sekunder' }}">
                        {{ $opt }}
                    </button>
                @endforeach
            </div>

            {{-- Upload --}}
            <label class="block border-[1.5px] border-dashed border-[#C7CFDA] rounded-card-sm p-[18px] text-center mb-1 bg-bg-lembut cursor-pointer">
                <input type="file" wire:model="productImage" accept="image/*" class="hidden" />
                @if ($productImage)
                    <div class="text-[12.5px] font-semibold text-hijau">✓ {{ $productImage->getClientOriginalName() }}</div>
                @else
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" class="mx-auto mb-[6px] block"><rect x="3" y="5" width="18" height="14" rx="2" stroke="#94A0AF" stroke-width="1.6"/><circle cx="9" cy="10" r="1.5" fill="#94A0AF"/><path d="M4 17L9 12L12 15L16 11L20 15" stroke="#94A0AF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <div class="text-[12.5px] font-semibold text-teks-sekunder">+ Upload Gambar Produk</div>
                @endif
            </label>
            @error('productImage') <div class="text-[11.5px] text-red-600 mb-2">{{ $message }}</div> @enderror
            <div class="mb-[14px]"></div>

            {{-- Link --}}
            <div class="text-xs font-bold text-teks-label mb-[6px]">Tambah Link (Shopee / TikTok)</div>
            <div class="flex items-center gap-2 mb-2">
                <input wire:model="productLink" type="text" placeholder="https://shopee.com.my/..." class="flex-1 box-border px-3 py-[10px] rounded-btn border border-border text-[12.5px] text-teks-gelap font-sans" />
            </div>
            @error('productLink') <div class="text-[11.5px] text-red-600 mb-2">{{ $message }}</div> @enderror
            @if ($productLink)
                <div class="text-[11.5px] text-hijau font-semibold mb-[18px]">✓ Auto-shorten akan dijana bila disimpan</div>
            @else
                <div class="mb-[18px]"></div>
            @endif

            {{-- Generate --}}
            <button type="button" wire:click="generate" wire:loading.attr="disabled" class="w-full bg-gradient-utama text-white text-center py-[14px] rounded-btn text-[15px] font-bold mb-[18px] flex items-center justify-center gap-2 disabled:opacity-60">
                <span>✨</span> <span wire:loading.remove wire:target="generate">Generate Copywriting</span><span wire:loading wire:target="generate">Menjana...</span>
            </button>
            @error('generate') <div class="text-[11.5px] text-red-600 -mt-3 mb-4">{{ $message }}</div> @enderror

            {{-- Preview --}}
            <div class="border border-border rounded-card-sm p-[15px] mb-4 bg-bg-lembut">
                <div class="flex items-center justify-between mb-2">
                    <div class="text-[11px] font-bold text-teks-muted uppercase tracking-[0.4px]">Preview Caption</div>
                    <div class="text-[11px] text-teks-muted">{{ $captionLength }}/500</div>
                </div>
                <div class="text-[13.5px] text-teks-gelap leading-[1.65]">
                    {{ $captionText ?: 'Klik "Generate Copywriting" untuk jana caption.' }}
                </div>
            </div>

            @if (count($hooks))
                {{-- Hooks --}}
                <div class="text-xs font-bold text-teks-label mb-2">🪝 Cadangan Hook Ayat Pembuka</div>
                <div class="flex flex-col gap-[7px] mb-4">
                    @foreach ($hooks as $hook)
                        <div class="border border-border rounded-btn px-3 py-[10px] text-[12.5px] text-teks-label cursor-pointer leading-[1.4]">
                            {{ $hook }}
                        </div>
                    @endforeach
                </div>
            @endif

            @if (count($hashtags))
                {{-- Hashtags --}}
                <div class="text-xs font-bold text-teks-label mb-2">Cadangan Hashtag</div>
                <div class="flex flex-wrap gap-[7px] mb-5">
                    @foreach ($hashtags as $tag)
                        <div class="bg-biru-tint text-biru-utama text-xs font-semibold px-[11px] py-[6px] rounded-full">{{ $tag }}</div>
                    @endforeach
                </div>
            @endif

            @error('quota')
                <div class="bg-warning-bg text-warning text-[12.5px] font-semibold px-3 py-[10px] rounded-btn mb-3">
                    {{ $message }} <a href="{{ route('harga') }}" wire:navigate class="underline">Lihat plan →</a>
                </div>
            @enderror

            {{-- Actions --}}
            <div class="flex gap-[10px]">
                <button type="button" wire:click="saveDraft" class="flex-1 border border-biru-utama text-biru-utama text-center py-3 rounded-btn text-[13.5px] font-bold">
                    Simpan Draf
                </button>
                <button type="button" wire:click="schedulePost" class="flex-1 bg-biru-utama text-white text-center py-3 rounded-btn text-[13.5px] font-bold">
                    Jadualkan Post
                </button>
            </div>
        </div>
    </x-popup-card>
</div>
