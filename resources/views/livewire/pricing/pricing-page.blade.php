<div class="p-6 md:p-9 lg:p-12">
    <div class="text-center mb-9">
        <div class="text-[26px] font-extrabold text-teks-gelap">Pilih Plan Anda</div>
        <div class="text-sm text-teks-sekunder mt-2">Upgrade untuk lebih post, lebih akaun &amp; analytics penuh.</div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-[22px] mb-8">
        @foreach ($plans as $plan)
            <div class="relative rounded-card p-7 {{ $plan['popular'] ? 'border-2 border-biru-utama shadow-[0_8px_28px_rgba(24,95,165,0.15)]' : 'border border-border' }}">
                @if ($plan['popular'])
                    <div class="absolute -top-[13px] left-7 bg-kuning text-[#7A4E0E] text-[11.5px] font-extrabold px-[14px] py-[6px] rounded-full">
                        ⭐ Popular
                    </div>
                @endif

                <div class="text-[15px] font-bold text-teks-gelap mb-[6px]">{{ $plan['name'] }}</div>
                <div class="text-[13px] text-teks-sekunder mb-5">{{ $plan['desc'] }}</div>

                <div class="flex items-baseline gap-1 mb-[22px]">
                    <div class="text-[34px] font-extrabold text-teks-gelap">{{ $plan['price'] }}</div>
                    <div class="text-[13px] text-teks-muted font-semibold">/bulan</div>
                </div>

                @if ($plan['isCurrent'])
                    <div class="w-full text-center py-3 rounded-btn text-sm font-bold mb-6 bg-hijau-bg text-hijau">
                        Plan Semasa
                    </div>
                @else
                    <form method="POST" action="{{ route('billing.checkout', $plan['id']) }}">
                        @csrf
                        <button type="submit" class="w-full text-center py-3 rounded-btn text-sm font-bold mb-6
                            {{ $plan['popular'] ? 'bg-biru-utama text-white' : 'border border-biru-utama text-biru-utama' }}">
                            Langgan Sekarang
                        </button>
                    </form>
                @endif

                <div class="flex flex-col gap-3">
                    @foreach ($plan['features'] as $feature)
                        <div class="flex items-start gap-[9px] text-[13px] text-teks-label">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="shrink-0 mt-[2px]"><path d="M5 13L9 17L19 7" stroke="#185FA5" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ $feature }}
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="flex items-center justify-center gap-[18px] pt-2 flex-wrap">
        <div class="text-[12.5px] text-teks-muted font-semibold">Pembayaran selamat melalui</div>
        <div class="bg-[#16202B] text-white text-[11.5px] font-extrabold px-3 py-[6px] rounded-md">CHIP</div>
        <div class="bg-biru-tint text-biru-utama text-[11.5px] font-extrabold px-3 py-[6px] rounded-md">FPX</div>
        <div class="bg-[#5A2D82] text-white text-[11.5px] font-extrabold px-3 py-[6px] rounded-md">DuitNow</div>
        <div class="bg-[#1A1F71] text-white text-[11.5px] font-extrabold px-3 py-[6px] rounded-md">VISA</div>
        <div class="bg-[#EB001B] text-white text-[11.5px] font-extrabold px-3 py-[6px] rounded-md">Mastercard</div>
    </div>
</div>
