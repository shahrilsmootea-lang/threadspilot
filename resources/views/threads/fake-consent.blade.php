<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <title>Threads — Sahkan Akses (Mod Ujian)</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-bg-halaman min-h-screen flex items-center justify-center font-sans">
    <div class="w-full max-w-[400px] bg-white rounded-card shadow-card overflow-hidden p-7 text-center">
        <div class="bg-warning-bg text-warning text-[11px] font-bold px-[10px] py-[5px] rounded-full inline-block mb-4">
            ⚠️ Mod Ujian (THREADS_FAKE_MODE)
        </div>
        <div class="text-lg font-extrabold text-teks-gelap mb-2">ThreadPilot nak akses akaun Threads anda</div>
        <div class="text-[13px] text-teks-sekunder mb-6 leading-[1.5]">
            Ini simulasi skrin kebenaran Threads sebenar — untuk pembangunan tempatan sahaja
            (belum ada Meta App yang diluluskan).
        </div>
        <form method="GET" action="{{ route('connect-threads.fake-consent') }}" class="flex flex-col gap-3">
            <input type="hidden" name="state" value="{{ $state }}">
            <button type="submit" name="approve" value="1" class="w-full bg-biru-utama text-white text-center py-3 rounded-btn text-sm font-bold">
                Benarkan Akses
            </button>
            <a href="{{ route('register') }}" class="w-full border border-border text-center py-3 rounded-btn text-sm font-semibold text-teks-label">
                Batal
            </a>
        </form>
    </div>
</body>
</html>
