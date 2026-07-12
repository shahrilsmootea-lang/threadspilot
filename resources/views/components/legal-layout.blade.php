@props(['title'])
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — ThreadPilot</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-bg-halaman font-sans text-teks-gelap">
    <div class="max-w-3xl mx-auto px-6 py-12">
        <a href="{{ route('register') }}" class="text-biru-utama text-sm font-semibold">&larr; Kembali ke ThreadPilot</a>
        <div class="bg-white rounded-card shadow-card p-8 md:p-10 mt-6 [&_h2]:text-lg [&_h2]:font-extrabold [&_h2]:text-teks-gelap [&_h2]:mt-8 [&_h2]:mb-3 [&_h3]:text-sm [&_h3]:font-bold [&_h3]:text-teks-label [&_h3]:mt-5 [&_h3]:mb-2 [&_p]:text-[13.5px] [&_p]:text-teks-sekunder [&_p]:leading-[1.7] [&_p]:mb-3 [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:text-[13.5px] [&_ul]:text-teks-sekunder [&_ul]:leading-[1.7] [&_ul]:mb-3 [&_li]:mb-1">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
