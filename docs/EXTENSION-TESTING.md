# ThreadPilot Extension — Panduan Install & Ujian (Dev)

## 1. Load Extension (Unpacked) di Chrome

1. Buka Chrome → `chrome://extensions`
2. Hidupkan **Developer mode** (togol kanan atas)
3. Klik **Load unpacked** → pilih folder `threadpilot/extension/`
4. Ikon ThreadPilot akan muncul di toolbar Chrome

## 2. Setup untuk Test Tempatan

- Pastikan `php artisan serve` (atau setara) berjalan di `http://127.0.0.1:8000`
- `lib/config.js` sudah default ke `http://127.0.0.1:8000/api/v1` — tukar `API_BASE_URL` kepada domain production bila deploy nanti (satu baris sahaja)
- Log masuk popup guna akaun ThreadPilot web sedia ada (yang sudah sah OTP)

## 3. Apa Yang Boleh Diuji Sekarang (Tanpa Akaun Threads Sebenar)

- **Login popup** → sepatutnya dapat token & papar nama + akaun Threads tersambung (dari `/api/v1/me`)
- **Senarai "Post Akan Datang"** → tarik dari `/api/v1/posts/upcoming`
- **Poll automatik** (`background.js`, setiap 1 minit) & **butang "Post Sekarang"** akan cuba cari tab `threads.com` (atau `threads.net` sebagai fallback) dan hantar mesej `THREADPILOT_GET_USERNAME` / `THREADPILOT_POST_TO_THREADS` — buka `chrome://extensions` → klik **service worker** (bawah nama extension) untuk tengok console log poll ni berjalan

## 4. Apa Yang TIDAK BOLEH Diuji Tanpa Akaun Threads Sebenar

Automasi composer (`content/threads.js`) memerlukan sesi log masuk **Threads sebenar** untuk diuji betul-betul — ini automasi DOM atas laman pihak ketiga, bukan API rasmi, jadi:

- Selector dalam `lib/config.js` (`THREADS_SELECTORS`) sudah **disahkan** terhadap threads.com sebenar (2026-07-13) — tapi Meta boleh ubah bila-bila masa tanpa notis, jadi kalau automasi mula gagal, langkah pertama ialah sahkan semula selector ni
- Kalau Threads ubah struktur halaman, buka Threads dalam Chrome, buka DevTools (`F12`) → Inspect elemen composer sebenar (butang "New thread", kotak teks, butang "Post") → kemaskini `THREADS_SELECTORS` di `lib/config.js` supaya padan

### Cara sahkan/kemaskini selector

1. Log masuk `threads.com` dalam Chrome
2. Buka DevTools → tab **Elements**
3. Klik butang "New thread" → `Inspect` → catat `aria-label` atau atribut unik lain
4. Ulang untuk kotak teks composer, input fail gambar, dan butang "Post"
5. Kemaskini nilai dalam `THREADPILOT_CONFIG.THREADS_SELECTORS` (satu tempat sahaja, `lib/config.js`)
6. Reload extension (`chrome://extensions` → ikon refresh) dan uji semula guna butang "Post Sekarang" dalam popup

## 5. Nota Chrome Web Store (Bila Sedia untuk Terbit)

- Perlukan akaun Developer Chrome Web Store (bayaran one-time USD5)
- `manifest.json` sudah MV3-compliant; semak semula `host_permissions` (buang `127.0.0.1`/`localhost`, tinggal domain production sahaja)
- Sediakan screenshot popup + huraian ringkas untuk listing
- Google review boleh ambil beberapa hari — automasi laman pihak ketiga (Threads) mungkin ditanya justifikasi tambahan semasa review

## 6. Risiko Diketahui (ingatkan diri semula)

- **ToS Threads/Meta**: automasi composer bukan cara rasmi — ada risiko tindakan akaun. Papar disclaimer jelas kepada user semasa mereka aktifkan extension.
- **Chrome mesti terbuka**: post tertunggak akan auto-dihantar sebaik Chrome dibuka semula (`posts:reset-stuck-claims` + `/posts/due` design dah sokong catch-up ni), tapi user perlu faham Chrome kena hidup untuk auto-post real-time.
