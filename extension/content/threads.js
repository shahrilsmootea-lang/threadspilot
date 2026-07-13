// Content script berjalan pada https://www.threads.net/* — automasi composer.
//
// FRAGIL BY NATURE: ini automasi DOM atas laman pihak ketiga (bukan API rasmi), jadi ia AKAN
// rosak bila Threads ubah struktur halaman mereka. Semua selector diasingkan dalam
// lib/config.js (THREADPILOT_CONFIG.THREADS_SELECTORS) — kemaskini di sana dahulu bila ada
// masalah, jangan hardcode selector baru terus dalam fail ni.

const { THREADS_SELECTORS, ACTION_TIMEOUT_SECONDS } = THREADPILOT_CONFIG;

chrome.runtime.onMessage.addListener((message, sender, sendResponse) => {
  if (message.type === 'THREADPILOT_GET_USERNAME') {
    sendResponse({ username: detectLoggedInUsername() });
    return false;
  }

  if (message.type === 'THREADPILOT_POST_TO_THREADS') {
    postToThreads(message.payload)
      .then((result) => sendResponse(result))
      .catch((e) => sendResponse({ success: false, reason: e.message }));
    return true; // async response
  }
});

function detectLoggedInUsername() {
  const link = document.querySelector(THREADS_SELECTORS.ownProfileLink);
  if (!link) return null;

  // Href profil biasanya bentuk "/@handle" — tarik handle & tambah "@" balik supaya padan
  // format username yang kita simpan dalam threads_accounts.username ("@handle").
  const match = link.getAttribute('href')?.match(/^\/@([^/?#]+)/);
  return match ? `@${match[1]}` : null;
}

async function postToThreads({ caption, hashtags, link, mediaUrls }) {
  const composerButton = await waitForElement(THREADS_SELECTORS.newThreadButton);
  if (!composerButton) {
    return { success: false, reason: 'Butang "New thread" tidak dijumpai — mungkin selector perlu dikemaskini.' };
  }
  composerButton.click();

  const textbox = await waitForElement(THREADS_SELECTORS.composerTextbox);
  if (!textbox) {
    return { success: false, reason: 'Kotak teks composer tidak dijumpai.' };
  }

  const fullText = buildCaptionText(caption, hashtags, link);
  await typeIntoContentEditable(textbox, fullText);

  if (mediaUrls?.length > 0) {
    const attached = await attachImages(mediaUrls);
    if (!attached) {
      // Tak fatal — teruskan post teks sahaja, tapi makluman dalam sebab kalau gagal keseluruhan.
      console.warn('[ThreadPilot] Gagal lampir gambar, teruskan dengan teks sahaja.');
    }
  }

  const submitButton = await waitForElement(THREADS_SELECTORS.postSubmitButton);
  if (!submitButton || submitButton.disabled) {
    return { success: false, reason: 'Butang hantar tidak dijumpai atau tidak aktif.' };
  }
  submitButton.click();

  const confirmed = await waitForElement(THREADS_SELECTORS.postSuccessIndicator, ACTION_TIMEOUT_SECONDS);
  if (!confirmed) {
    return { success: false, reason: 'Tiada pengesahan post berjaya dalam masa yang ditetapkan.' };
  }

  return { success: true, threadsPostId: null };
}

function buildCaptionText(caption, hashtags, link) {
  let text = caption ?? '';

  if (hashtags?.length > 0) {
    text += '\n\n' + hashtags.join(' ');
  }

  if (link) {
    text += `\n\n${link}`;
  }

  return text;
}

async function typeIntoContentEditable(el, text) {
  el.focus();
  document.execCommand('insertText', false, text);
  // Cadangan sandaran jika execCommand tak disokong/dilumpuhkan — dispatch input event manual.
  el.dispatchEvent(new InputEvent('input', { bubbles: true, data: text }));
  await sleep(200);
}

async function attachImages(urls) {
  const fileInput = document.querySelector(THREADS_SELECTORS.imageFileInput);
  if (!fileInput) return false;

  try {
    const files = await Promise.all(urls.map((url) => urlToFile(url)));
    const dataTransfer = new DataTransfer();
    files.forEach((file) => dataTransfer.items.add(file));
    fileInput.files = dataTransfer.files;
    fileInput.dispatchEvent(new Event('change', { bubbles: true }));
    await sleep(500);
    return true;
  } catch (e) {
    console.error('[ThreadPilot] attachImages gagal:', e);
    return false;
  }
}

async function urlToFile(url) {
  const response = await fetch(url);
  const blob = await response.blob();
  const filename = url.split('/').pop()?.split('?')[0] || 'image.jpg';
  return new File([blob], filename, { type: blob.type });
}

function waitForElement(selector, timeoutSeconds = ACTION_TIMEOUT_SECONDS) {
  return new Promise((resolve) => {
    const existing = document.querySelector(selector);
    if (existing) {
      resolve(existing);
      return;
    }

    const observer = new MutationObserver(() => {
      const el = document.querySelector(selector);
      if (el) {
        observer.disconnect();
        resolve(el);
      }
    });

    observer.observe(document.body, { childList: true, subtree: true });

    setTimeout(() => {
      observer.disconnect();
      resolve(null);
    }, timeoutSeconds * 1000);
  });
}

function sleep(ms) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}
