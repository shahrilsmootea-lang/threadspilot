@php
    $icons = [
        'home' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 11L12 4L20 11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 10V19H18V10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'buat-post' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
        'kalendar' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="4" y="5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M4 9H20M8 3V6M16 3V6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'tetapan' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M12 3V5M12 19V21M4.2 4.2L5.6 5.6M18.4 18.4L19.8 19.8M3 12H5M19 12H21M4.2 19.8L5.6 18.4M18.4 5.6L19.8 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'akaun' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.8"/><path d="M5 20C5 16.5 8 14.5 12 14.5C16 14.5 19 16.5 19 20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
    ];
@endphp

<div class="w-[240px] h-full bg-white border-r border-border flex flex-col shrink-0 font-sans">
    {{-- Brand --}}
    <div class="flex items-center gap-[10px] px-5 pt-[22px] pb-[18px] border-b border-border">
        <div class="w-[38px] h-[38px] rounded-btn bg-biru-utama relative flex items-center justify-center shrink-0">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M21 3L3 10.5L10.5 13.5L13.5 21L21 3Z" stroke="#FFFFFF" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/></svg>
            <div class="absolute -right-1 -bottom-1 w-3 h-3 rounded-full bg-kuning border-2 border-white"></div>
        </div>
        <div class="text-[17px] font-extrabold text-teks-gelap tracking-[-0.3px]">ThreadPilot</div>
    </div>

    {{-- Nav --}}
    <div class="px-3 py-4 flex flex-col gap-1 flex-1">
        @foreach ($navItems as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}" wire:navigate
               class="flex items-center gap-[11px] px-3 py-[10px] rounded-btn cursor-pointer border-l-[3px] {{ $active ? 'bg-biru-tint border-kuning' : 'border-transparent' }}">
                <span class="w-5 h-5 flex items-center justify-center {{ $active ? 'text-biru-utama' : 'text-teks-sekunder' }}">
                    {!! $icons[$item['key']] !!}
                </span>
                <span class="text-[14.5px] {{ $active ? 'font-bold text-biru-utama' : 'font-medium text-teks-sekunder' }}">
                    {{ $item['label'] }}
                </span>
            </a>
        @endforeach
    </div>

    {{-- Upgrade card --}}
    <div class="mx-[14px] mb-[18px] p-4 rounded-card-sm bg-gradient-utama relative overflow-hidden">
        <div class="absolute -top-[18px] -right-[18px] w-[70px] h-[70px] rounded-full bg-kuning opacity-[0.18]"></div>
        <div class="text-[12px] font-bold text-kuning uppercase tracking-[0.4px]">Plan: {{ $planLabel }}</div>
        <div class="text-[13px] text-white/85 mt-1 leading-[1.4]">{{ $planNote }}</div>
        <a href="{{ route('harga') }}" wire:navigate class="mt-[10px] block bg-kuning text-biru-gelap text-[12.5px] font-bold text-center py-2 rounded-lg">
            Upgrade ke Pro
        </a>
    </div>
</div>
