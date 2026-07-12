@php
    $nicheIcons = [
        'fesyen' => '<svg width="30" height="30" viewBox="0 0 24 24" fill="none"><path d="M12 4L9 7L4 10L6 19H18L20 10L15 7L12 4Z" stroke="#185FA5" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 7C9 8.7 10.3 10 12 10C13.7 10 15 8.7 15 7" stroke="#185FA5" stroke-width="1.6"/></svg>',
        'kecantikan' => '<svg width="30" height="30" viewBox="0 0 24 24" fill="none"><path d="M12 3C13 6 15 7 17 8C15 9 13 10 12 13C11 10 9 9 7 8C9 7 11 6 12 3Z" stroke="#185FA5" stroke-width="1.4" stroke-linejoin="round"/><path d="M6 16L7 20M18 16L17 20" stroke="#185FA5" stroke-width="1.4" stroke-linecap="round"/></svg>',
        'makanan' => '<svg width="30" height="30" viewBox="0 0 24 24" fill="none"><path d="M6 3V11C6 12.1 6.9 13 8 13V21M6 3V13M10 3V13" stroke="#185FA5" stroke-width="1.5" stroke-linecap="round"/><path d="M17 3C17 3 15 5 15 9C15 11.2 16 12 17 12V21" stroke="#185FA5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'gadget' => '<svg width="30" height="30" viewBox="0 0 24 24" fill="none"><rect x="7" y="3" width="10" height="18" rx="2" stroke="#185FA5" stroke-width="1.6"/><path d="M10.5 18H13.5" stroke="#185FA5" stroke-width="1.6" stroke-linecap="round"/></svg>',
        'kesihatan' => '<svg width="30" height="30" viewBox="0 0 24 24" fill="none"><path d="M12 20C12 20 4 15 4 9.5C4 6.5 6.2 4.5 8.8 4.5C10.2 4.5 11.3 5.2 12 6.2C12.7 5.2 13.8 4.5 15.2 4.5C17.8 4.5 20 6.5 20 9.5C20 15 12 20 12 20Z" stroke="#185FA5" stroke-width="1.5" stroke-linejoin="round"/><path d="M6 11H9L10.5 8L13 14L14.5 11H18" stroke="#185FA5" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'parenting' => '<svg width="30" height="30" viewBox="0 0 24 24" fill="none"><circle cx="9" cy="7" r="2.4" stroke="#185FA5" stroke-width="1.5"/><circle cx="17" cy="9" r="1.8" stroke="#185FA5" stroke-width="1.5"/><path d="M4 19C4 15.5 6.2 13 9 13C11.4 13 13.3 14.8 13.8 17.2M13.5 19C13.5 16.3 15.1 14.5 17 14.5C18.9 14.5 20 16.3 20 19" stroke="#185FA5" stroke-width="1.5" stroke-linecap="round"/></svg>',
        'bisnes' => '<svg width="30" height="30" viewBox="0 0 24 24" fill="none"><rect x="4" y="8" width="16" height="11" rx="2" stroke="#185FA5" stroke-width="1.6"/><path d="M9 8V6C9 5 9.9 4 11 4H13C14.1 4 15 5 15 6V8" stroke="#185FA5" stroke-width="1.6"/></svg>',
        'travel' => '<svg width="30" height="30" viewBox="0 0 24 24" fill="none"><path d="M21 3L3 10.5L10.5 13.5L13.5 21L21 3Z" stroke="#185FA5" stroke-width="1.6" stroke-linejoin="round"/></svg>',
    ];
@endphp

<div class="pt-6 px-6 pb-[22px]">
    <div class="text-[19px] font-extrabold text-teks-gelap mb-1">Pilih Niche Anda</div>
    <div class="text-[12.5px] text-teks-sekunder mb-4 leading-[1.5]">
        Pilih 1 atau lebih supaya AI jana caption yang tepat.
    </div>

    <div class="grid grid-cols-2 gap-[10px]">
        @foreach ($niches as $niche)
            @php $selected = in_array($niche['key'], $selectedNiches, true); @endphp
            <button type="button" wire:click="toggleNiche('{{ $niche['key'] }}')"
                class="rounded-card-sm px-[10px] py-[13px] border-[1.8px] text-center relative
                {{ $selected ? 'border-biru-utama bg-biru-tint' : 'border-border bg-white' }}">
                @if ($selected)
                    <div class="absolute top-[6px] right-[6px] w-4 h-4 rounded-full bg-biru-utama flex items-center justify-center">
                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none"><path d="M5 13L9 17L19 7" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                @endif
                <div class="w-[30px] h-[30px] mx-auto mb-2">{!! $nicheIcons[$niche['key']] !!}</div>
                <div class="text-[12.5px] font-semibold text-teks-gelap">{{ $niche['label'] }}</div>
            </button>
        @endforeach
    </div>

    <button type="button" wire:click="finishOnboarding" class="w-full mt-[18px] bg-biru-utama text-white text-center py-[13px] rounded-btn text-[14.5px] font-bold">
        Teruskan →
    </button>
</div>
