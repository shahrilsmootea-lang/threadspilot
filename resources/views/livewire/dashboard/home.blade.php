<div class="p-9 lg:p-10">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-7 flex-wrap gap-4">
        <div>
            <div class="text-2xl font-extrabold text-teks-gelap">Selamat balik, {{ $userName }} 👋</div>
            <div class="text-[13.5px] text-teks-sekunder mt-1">Ni ringkasan performance akaun Threads anda hari ni.</div>
        </div>
        <a href="{{ route('buat-post') }}" wire:navigate class="bg-biru-utama text-white px-5 py-3 rounded-btn text-sm font-bold flex items-center gap-2">
            <span class="text-base leading-none">+</span> Buat Post Baru
        </a>
    </div>

    @if ($extensionStatus)
        <div class="flex items-center gap-[6px] text-[12.5px] font-semibold mb-6 {{ $extensionStatus['connected'] ? 'text-hijau' : 'text-warning' }}">
            <div class="w-[8px] h-[8px] rounded-full {{ $extensionStatus['connected'] ? 'bg-hijau' : 'bg-warning' }}"></div>
            @if ($extensionStatus['connected'])
                ThreadPilot Extension Aktif
            @elseif ($extensionStatus['lastSeen'])
                Extension terakhir aktif {{ $extensionStatus['lastSeen'] }} — pastikan Chrome dibuka untuk auto-post
            @else
                Extension belum disambung — pasang ThreadPilot Extension untuk auto-post berfungsi
            @endif
        </div>
    @endif

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-[18px] mb-7">
        @foreach ($statCards as $card)
            <div class="border border-border rounded-card-sm p-5 {{ $card['highlight'] ? 'bg-biru-tint' : '' }}">
                <div class="text-[12.5px] font-semibold mb-[10px] {{ $card['highlight'] ? 'text-biru-utama' : 'text-teks-sekunder' }}">
                    {{ $card['label'] }}
                </div>
                <div class="text-[28px] font-extrabold text-teks-gelap">
                    {{ $card['value'] }}
                    @isset($card['unit'])
                        <span class="text-sm font-semibold text-teks-muted">{{ $card['unit'] }}</span>
                    @endisset
                </div>
                <div class="text-[11.5px] font-semibold mt-[6px] {{ $card['noteColor'] }}">{{ $card['note'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- Analytics + upcoming --}}
    <div class="grid grid-cols-1 xl:grid-cols-[1.4fr_1fr] gap-5">
        <div class="border border-border rounded-card-sm p-[22px]">
            <div class="flex items-center justify-between mb-[18px]">
                <div class="text-[15px] font-bold text-teks-gelap">Analytics Ringkas — Engagement</div>
                <div class="text-xs text-teks-muted font-semibold">7 hari terakhir</div>
            </div>
            <div class="flex items-end gap-3 h-[120px] px-1">
                @foreach ($chartBars as $bar)
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <div class="w-full rounded-t-md {{ $bar['peak'] ? 'bg-biru-utama' : 'bg-[#C9DDF0]' }}" style="height: {{ $bar['height'] }}px"></div>
                        <div class="text-[11px] text-teks-muted font-semibold">{{ $bar['label'] }}</div>
                    </div>
                @endforeach
            </div>
            <div class="flex gap-6 mt-5 pt-[18px] border-t border-border">
                <div>
                    <div class="text-[11.5px] text-teks-muted font-semibold">Avg Likes</div>
                    <div class="text-[17px] font-extrabold text-teks-gelap mt-[3px]">{{ $avgLikes }}</div>
                </div>
                <div>
                    <div class="text-[11.5px] text-teks-muted font-semibold">Avg Reply</div>
                    <div class="text-[17px] font-extrabold text-teks-gelap mt-[3px]">{{ $avgReply }}</div>
                </div>
                <div>
                    <div class="text-[11.5px] text-teks-muted font-semibold">Followers Growth</div>
                    <div class="text-[17px] font-extrabold text-hijau mt-[3px]">{{ $followersGrowth }}</div>
                </div>
            </div>
        </div>

        <div class="border border-border rounded-card-sm p-[22px]">
            <div class="text-[15px] font-bold text-teks-gelap mb-4">Post Akan Datang</div>
            <div class="flex flex-col gap-3">
                @forelse ($upcomingPosts as $post)
                    <div class="flex items-center gap-[11px]">
                        <div class="w-2 h-2 rounded-full shrink-0 {{ $post['color'] }}"></div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[13px] font-semibold text-teks-gelap truncate">{{ $post['title'] }}</div>
                            <div class="text-[11.5px] text-teks-muted">{{ $post['time'] }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-[13px] text-teks-muted">Tiada post akan datang lagi.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
