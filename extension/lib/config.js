// Konfigurasi extension ThreadPilot. Tukar API_BASE_URL bila deploy ke production.
//
// PENTING (selector Threads): DOM threads.com BUKAN API rasmi — ia boleh berubah bila-bila
// masa tanpa notis. Semua selector CSS/text yang content script guna untuk automasi composer
// diasingkan DI SINI SAHAJA supaya bila Threads ubah struktur halaman mereka, kita cuma perlu
// kemaskini fail ni (bukan gali semula seluruh content/threads.js).
const THREADPILOT_CONFIG = {
  API_BASE_URL: 'http://127.0.0.1:8000/api/v1',

  POLL_INTERVAL_MINUTES: 1,

  // Berapa lama (saat) tunggu composer/hasil post sebelum anggap gagal.
  ACTION_TIMEOUT_SECONDS: 20,

  // Disahkan terhadap threads.com sebenar (2026-07-13): Meta tak guna aria-label/data-testid
  // pada butang² ni (semua <div role="button">), jadi kita padan ikut teks tepat, bukan CSS
  // selector semata-mata. Lihat findByRoleText() dalam content/threads.js.
  THREADS_SELECTORS: {
    // Butang "New thread" (sidebar/nav) untuk buka dialog composer.
    newThreadButton: { role: 'button', text: 'New thread' },

    // Dialog composer yang terbuka lepas klik "New thread".
    composerDialog: 'div[role="dialog"]',

    // Kotak teks composer (contenteditable), diskop dalam composerDialog.
    composerTextbox: 'div[contenteditable="true"][role="textbox"]',

    // Input fail tersembunyi untuk lampir gambar, diskop dalam composerDialog.
    imageFileInput: 'input[type="file"]',

    // Butang hantar/terbitkan, diskop dalam composerDialog (elak clash dengan butang
    // "Post" pada composer ringkas di homepage yang berada luar dialog).
    postSubmitButton: { role: 'button', text: 'Post' },

    // Pautan profil sendiri (sidebar) — sentiasa elemen <a href="/@..."> PERTAMA dalam DOM
    // (sidebar render sebelum feed), guna untuk kesan username akaun yang sedang login.
    ownProfileLink: 'a[href^="/@"]',
  },
};

// self.* supaya boleh diakses dari service worker (importScripts) & content script (window).
if (typeof self !== 'undefined') {
  self.THREADPILOT_CONFIG = THREADPILOT_CONFIG;
}
