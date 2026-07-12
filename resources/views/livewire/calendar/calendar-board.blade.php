<div class="p-9 lg:p-10">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div class="flex items-center gap-[14px]">
            <div class="text-[22px] font-extrabold text-teks-gelap capitalize">{{ $monthLabel }}</div>
            <div class="flex gap-[6px]">
                <button type="button" wire:click="previousMonth" class="w-[30px] h-[30px] rounded-lg border border-border flex items-center justify-center">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M15 18L9 12L15 6" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <button type="button" wire:click="nextMonth" class="w-[30px] h-[30px] rounded-lg border border-border flex items-center justify-center">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M9 6L15 12L9 18" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>
        </div>
        <div class="flex items-center gap-4 flex-wrap">
            <div class="flex items-center gap-[6px] text-[12.5px] text-teks-label font-semibold">
                <div class="w-[9px] h-[9px] rounded-full bg-biru-utama"></div> Auto-post
            </div>
            <div class="flex items-center gap-[6px] text-[12.5px] text-teks-label font-semibold">
                <div class="w-[9px] h-[9px] rounded-full bg-kuning"></div> Draf
            </div>
            <a href="{{ route('buat-post') }}" wire:navigate class="bg-biru-utama text-white px-4 py-[10px] rounded-[9px] text-[13.5px] font-bold">
                + Tambah Post
            </a>
        </div>
    </div>

    {{-- Grid --}}
    <div class="overflow-x-auto">
        <div class="grid grid-cols-7 border border-border rounded-card-sm overflow-hidden min-w-[700px]">
            @foreach ($weekdayLabels as $wd)
                <div class="p-[10px] text-center text-xs font-bold text-teks-muted bg-bg-lembut border-b border-border">{{ $wd }}</div>
            @endforeach

            @foreach ($calendarCells as $cell)
                <div
                    x-on:dragover.prevent
                    x-on:drop.prevent="$wire.movePost($event.dataTransfer.getData('postId'), '{{ $cell['dateIso'] }}')"
                    class="min-h-[92px] p-2 border-r border-b border-border {{ $cell['isToday'] ? 'bg-[#FDF6E9]' : 'bg-white' }} {{ $cell['inMonth'] ? '' : 'opacity-[0.35]' }}">
                    <div class="flex items-center mb-[6px]">
                        <div class="text-[12.5px] w-5 h-5 rounded-full flex items-center justify-center
                            {{ $cell['isToday'] ? 'font-extrabold text-white bg-biru-utama' : ($cell['inMonth'] ? 'font-semibold text-teks-gelap' : 'font-semibold text-[#B6BEC9]') }}">
                            {{ $cell['label'] }}
                        </div>
                    </div>
                    <div class="flex flex-col gap-1">
                        @foreach ($cell['chips'] as $chip)
                            <div
                                draggable="true"
                                x-on:dragstart="$event.dataTransfer.setData('postId', '{{ $chip['id'] }}')"
                                class="text-[10.5px] font-bold px-[6px] py-1 rounded-md truncate cursor-grab {{ $chip['auto'] ? 'bg-biru-tint text-biru-utama' : 'bg-warning-bg text-warning' }}">
                                {{ $chip['time'] }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
