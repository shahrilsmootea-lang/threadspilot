<div class="p-9 lg:p-10 flex flex-col gap-5">
    <div class="text-[22px] font-extrabold text-teks-gelap mb-1">Tetapan &amp; Akaun</div>

    @if (session('status'))
        <div class="text-[12.5px] text-hijau font-semibold">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Profil --}}
        <div class="border border-border rounded-card-sm p-6">
            <div class="text-sm font-bold text-teks-gelap mb-[18px]">Profil Pengguna</div>
            <div class="flex items-center gap-[14px]">
                <div class="w-14 h-14 rounded-full bg-biru-utama text-white text-xl font-extrabold flex items-center justify-center shrink-0">
                    {{ $initial }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-[15.5px] font-bold text-teks-gelap truncate">{{ $name }}</div>
                    <div class="text-[12.5px] text-teks-sekunder truncate">{{ $email }}</div>
                </div>
                <button type="button" class="border border-border px-[14px] py-2 rounded-lg text-[12.5px] font-semibold text-teks-label shrink-0">
                    Edit
                </button>
            </div>
        </div>

        {{-- Plan & Pembayaran --}}
        <div class="border border-border rounded-card-sm p-6">
            <div class="text-sm font-bold text-teks-gelap mb-[14px]">Plan &amp; Pembayaran</div>
            @if ($subscription && $subscription->isActive())
                <div class="flex items-center justify-between mb-3 gap-3">
                    <div>
                        <div class="text-[15px] font-bold text-teks-gelap">
                            {{ $subscription->plan->name }} Plan — RM{{ number_format($subscription->plan->price_cents / 100, 0) }}/bulan
                        </div>
                        <div class="text-xs text-teks-sekunder mt-[2px]">
                            Renew seterusnya: {{ $subscription->current_period_end?->translatedFormat('d F Y') }}
                        </div>
                    </div>
                    <div class="bg-hijau-bg text-hijau text-[11.5px] font-bold px-[11px] py-[5px] rounded-full shrink-0">Aktif</div>
                </div>
            @else
                <div class="text-[13px] text-teks-sekunder mb-3">Anda belum melanggan sebarang plan.</div>
            @endif
            <a href="{{ route('harga') }}" wire:navigate class="block border border-biru-utama text-biru-utama text-center py-[10px] rounded-[9px] text-[13px] font-bold">
                Urus Pembayaran
            </a>
        </div>
    </div>

    {{-- Template Caption --}}
    <div class="border border-border rounded-card-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="text-sm font-bold text-teks-gelap">Template Caption Tersimpan</div>
            @unless ($showTemplateForm)
                <button type="button" wire:click="showNewTemplateForm" class="text-[12.5px] font-bold text-biru-utama">+ Template Baru</button>
            @endunless
        </div>

        @if ($showTemplateForm)
            <div class="border border-border rounded-btn p-4 mb-4 flex flex-col gap-3">
                <input wire:model="newTemplateName" type="text" placeholder="Nama template" class="w-full box-border px-3 py-2 rounded-btn border border-border text-[13px] font-sans" />
                @error('newTemplateName') <div class="text-[11.5px] text-red-600">{{ $message }}</div> @enderror
                <textarea wire:model="newTemplateBody" rows="3" placeholder="Teks caption..." class="w-full box-border px-3 py-2 rounded-btn border border-border text-[13px] font-sans"></textarea>
                @error('newTemplateBody') <div class="text-[11.5px] text-red-600">{{ $message }}</div> @enderror
                <div class="flex gap-2">
                    <button type="button" wire:click="saveTemplate" class="bg-biru-utama text-white px-4 py-2 rounded-btn text-[12.5px] font-bold">Simpan</button>
                    <button type="button" wire:click="$set('showTemplateForm', false)" class="border border-border px-4 py-2 rounded-btn text-[12.5px] font-semibold text-teks-label">Batal</button>
                </div>
            </div>
        @endif

        <div class="flex flex-col gap-[10px]">
            @forelse ($savedTemplates as $template)
                <div class="flex items-center justify-between gap-4 px-[14px] py-3 border border-border rounded-btn">
                    <div class="min-w-0">
                        <div class="text-[13.5px] font-semibold text-teks-gelap">{{ $template->name }}</div>
                        <div class="text-xs text-teks-muted mt-[2px] truncate max-w-[560px]">{{ $template->body }}</div>
                    </div>
                    <div class="flex gap-4 shrink-0">
                        <button type="button" wire:click="useTemplate({{ $template->id }})" class="text-[12.5px] font-semibold text-biru-utama">Guna</button>
                        <button type="button" wire:click="deleteTemplate({{ $template->id }})" wire:confirm="Padam template ini?" class="text-[12.5px] font-semibold text-teks-muted">Padam</button>
                    </div>
                </div>
            @empty
                <div class="text-[13px] text-teks-muted">Tiada template tersimpan lagi.</div>
            @endforelse
        </div>
    </div>

    {{-- Referral --}}
    <div class="border border-border rounded-card-sm p-6 bg-gradient-to-br from-biru-tint to-white">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <div class="text-sm font-bold text-teks-gelap mb-[5px]">Referral — Ajak Kawan, Dapat Diskaun</div>
                <div class="text-[12.5px] text-teks-sekunder leading-[1.5] max-w-md">
                    Kongsi kod anda. Setiap kawan yang langgan, anda dapat RM10 kredit.
                </div>
                @if ($referralCreditsCents > 0)
                    <div class="mt-[6px] text-[12.5px] text-biru-utama font-bold">
                        Anda dah kumpul RM{{ number_format($referralCreditsCents / 100, 0) }} kredit dari {{ $referralCount }} rakan 🎉
                    </div>
                @endif
            </div>
            <div class="flex items-center gap-[10px]" x-data="{ copied: false }">
                <div class="bg-white border-[1.5px] border-dashed border-biru-utama px-[18px] py-3 rounded-btn text-[15px] font-extrabold text-biru-utama tracking-[1px]">
                    {{ $referralCode }}
                </div>
                <button type="button"
                    x-on:click="navigator.clipboard.writeText('{{ url('/register?ref='.$referralCode) }}'); copied = true; setTimeout(() => copied = false, 2000)"
                    class="bg-biru-utama text-white px-4 py-3 rounded-btn text-[13px] font-bold">
                    <span x-show="!copied">Kopi Kod</span>
                    <span x-show="copied" x-cloak>Disalin! ✓</span>
                </button>
            </div>
        </div>
    </div>
</div>
