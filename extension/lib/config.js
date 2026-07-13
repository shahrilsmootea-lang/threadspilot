// Konfigurasi extension ThreadPilot. Tukar API_BASE_URL bila deploy ke production.
//
// PENTING (selector Threads): DOM threads.net BUKAN API rasmi — ia boleh berubah bila-bila
// masa tanpa notis. Semua selector CSS/text yang content script guna untuk automasi composer
// diasingkan DI SINI SAHAJA supaya bila Threads ubah struktur halaman mereka, kita cuma perlu
// kemaskini fail ni (bukan gali semula seluruh content/threads.js). Nilai di bawah ialah
// tekaan terbaik berdasarkan corak biasa Meta (aria-label, data-testid) — WAJIB disahkan &
// diselaraskan semula terhadap threads.net sebenar sebelum guna production (rujuk docs/EXTENSION-TESTING.md).
const THREADPILOT_CONFIG = {
  API_BASE_URL: 'http://127.0.0.1:8000/api/v1',

  POLL_INTERVAL_MINUTES: 1,

  // Berapa lama (saat) tunggu composer/hasil post sebelum anggap gagal.
  ACTION_TIMEOUT_SECONDS: 20,

  THREADS_SELECTORS: {
    // Butang "New thread" pada bar navigasi/FAB untuk buka composer.
    newThreadButton: '[aria-label="New thread" i], [aria-label="Utas baharu" i]',

    // Kotak teks composer (contenteditable) tempat caption ditaip.
    composerTextbox: 'div[contenteditable="true"][role="textbox"]',

    // Input fail tersembunyi untuk lampir gambar (biasa <input type="file">).
    imageFileInput: 'input[type="file"][accept*="image"]',

    // Butang hantar/terbitkan dalam composer.
    postSubmitButton: '[aria-label="Post" i], [aria-label="Siarkan" i]',

    // Elemen yang muncul untuk sahkan post berjaya diterbitkan (cth. composer tertutup / toast).
    postSuccessIndicator: '[data-testid="thread-composer-success"]',

    // Pautan profil sendiri (untuk kesan username akaun yang sedang login).
    ownProfileLink: 'a[href^="/@"][aria-label*="Profile" i], nav a[href^="/@"]',
  },
};

// self.* supaya boleh diakses dari service worker (importScripts) & content script (window).
if (typeof self !== 'undefined') {
  self.THREADPILOT_CONFIG = THREADPILOT_CONFIG;
}
