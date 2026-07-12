<div
    x-data="{ visible: !localStorage.getItem('threadpilot_cookie_consent') }"
    x-show="visible"
    x-cloak
    class="fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-border shadow-[0_-4px_24px_rgba(22,32,43,0.08)] p-4"
>
    <div class="max-w-4xl mx-auto flex items-center justify-between gap-4 flex-wrap">
        <div class="text-[12.5px] text-teks-sekunder leading-[1.5] flex-1 min-w-[240px]">
            Kami guna kuki penting sahaja untuk fungsi log masuk &amp; sesi. Dengan terus guna ThreadPilot, anda bersetuju dengan
            <a href="{{ route('privacy') }}" class="text-biru-utama font-semibold underline">Notis Privasi</a> kami.
        </div>
        <button
            type="button"
            x-on:click="localStorage.setItem('threadpilot_cookie_consent', '1'); visible = false"
            class="bg-biru-utama text-white px-4 py-2 rounded-btn text-[12.5px] font-bold shrink-0"
        >
            Faham &amp; Terima
        </button>
    </div>
</div>
