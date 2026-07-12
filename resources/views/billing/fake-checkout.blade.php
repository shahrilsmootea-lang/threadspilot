<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CHIP Checkout (Mod Ujian)</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-bg-halaman min-h-screen flex items-center justify-center font-sans">
    <div class="w-full max-w-[400px] bg-white rounded-card shadow-card overflow-hidden p-7 text-center">
        <div class="bg-warning-bg text-warning text-[11px] font-bold px-[10px] py-[5px] rounded-full inline-block mb-4">
            ⚠️ Mod Ujian (CHIP_FAKE_MODE)
        </div>
        <div class="text-lg font-extrabold text-teks-gelap mb-1">{{ $plan->name }} Plan</div>
        <div class="text-2xl font-extrabold text-biru-utama mb-4">RM{{ number_format($plan->price_cents / 100, 0) }}/bulan</div>
        <div class="text-[13px] text-teks-sekunder mb-6 leading-[1.5]">
            Ini simulasi skrin pembayaran CHIP sebenar — untuk pembangunan tempatan sahaja
            (belum ada akaun CHIP Collect sebenar).
        </div>
        <form method="POST" action="{{ route('billing.fake-checkout.confirm', $plan) }}" class="flex flex-col gap-3">
            @csrf
            <button type="submit" class="w-full bg-biru-utama text-white text-center py-3 rounded-btn text-sm font-bold">
                Simulasikan Pembayaran Berjaya
            </button>
            <a href="{{ route('harga') }}" class="w-full border border-border text-center py-3 rounded-btn text-sm font-semibold text-teks-label">
                Batal
            </a>
        </form>
    </div>
</body>
</html>
