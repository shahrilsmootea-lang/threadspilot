// Service worker ThreadPilot — poll backend & orkestrasi penghantaran post melalui content script.
//
// Reka bentuk "jeda rawak antara post" (brief §4.4): kita proses PALING BANYAK SATU post
// setiap alarm tick (bukan queue+setTimeout dalam satu tick), sebab MV3 service worker boleh
// dimatikan bila-bila masa (tak boleh percaya setTimeout panjang bertahan). Jarak semula jadi
// antara post = selang poll (POLL_INTERVAL_MINUTES, default 1 minit) — dah cukup untuk elak
// nampak macam spam-bot, dan lebih boleh dipercayai daripada cuba simulate delay dalam satu tick.

importScripts('lib/config.js', 'lib/api.js');

const ALARM_NAME = 'threadpilot-poll';

chrome.runtime.onInstalled.addListener(() => {
  chrome.alarms.create(ALARM_NAME, { periodInMinutes: THREADPILOT_CONFIG.POLL_INTERVAL_MINUTES });
});

chrome.alarms.onAlarm.addListener((alarm) => {
  if (alarm.name === ALARM_NAME) {
    pollAndProcessOne().catch((e) => console.error('[ThreadPilot] Poll error:', e));
  }
});

// Popup boleh trigger "Post Sekarang" secara manual — sama logik dengan alarm.
chrome.runtime.onMessage.addListener((message, sender, sendResponse) => {
  if (message.type === 'THREADPILOT_MANUAL_POLL') {
    pollAndProcessOne()
      .then((result) => sendResponse({ ok: true, result }))
      .catch((e) => sendResponse({ ok: false, error: e.message }));
    return true; // async response
  }
});

async function pollAndProcessOne() {
  const token = await THREADPILOT_API.getToken();
  if (!token) {
    return { skipped: 'no-token' };
  }

  const tab = await findOrOpenThreadsTab();
  if (!tab) {
    return { skipped: 'no-threads-tab' };
  }

  const username = await getLoggedInUsername(tab.id);
  if (!username) {
    return { skipped: 'not-logged-in' };
  }

  const duePosts = await THREADPILOT_API.postsDue(username);
  if (duePosts.length === 0) {
    return { skipped: 'nothing-due' };
  }

  const post = duePosts[0];

  try {
    await THREADPILOT_API.claimPost(post.id);
  } catch (e) {
    // Post ni dah di-claim tab/sesi lain (409) — biarkan, cuba lagi tick seterusnya.
    return { skipped: 'claim-conflict', postId: post.id };
  }

  let media = [];
  if (post.media_count > 0) {
    media = await THREADPILOT_API.postMedia(post.id).catch(() => []);
  }

  try {
    const result = await sendToContentScript(tab.id, {
      type: 'THREADPILOT_POST_TO_THREADS',
      payload: {
        caption: post.caption,
        hashtags: post.hashtags,
        link: post.link,
        mediaUrls: media.map((m) => m.url),
      },
    });

    if (result?.success) {
      await THREADPILOT_API.markPosted(post.id, result.threadsPostId ?? null);
      return { posted: post.id };
    }

    await THREADPILOT_API.markFailed(post.id, result?.reason ?? 'Content script tidak pasti sebab kegagalan.');
    return { failed: post.id, reason: result?.reason };
  } catch (e) {
    await THREADPILOT_API.markFailed(post.id, e.message ?? 'Ralat tidak diketahui semasa hantar ke Threads.');
    return { failed: post.id, reason: e.message };
  }
}

// Meta guna threads.com sebagai domain utama sekarang (threads.net masih wujud sebagai
// redirect lama) — semak kedua-dua supaya tab sedia ada dikesan tanpa kira domain mana user guna.
async function findOrOpenThreadsTab() {
  const existing = await chrome.tabs.query({ url: ['https://www.threads.com/*', 'https://www.threads.net/*'] });
  if (existing.length > 0) {
    return existing[0];
  }

  // Tiada tab Threads terbuka — buka satu di latar belakang supaya polling boleh teruskan.
  const tab = await chrome.tabs.create({ url: 'https://www.threads.com/', active: false });
  await waitForTabLoad(tab.id);

  return tab;
}

function waitForTabLoad(tabId, timeoutMs = 15000) {
  return new Promise((resolve) => {
    const timeout = setTimeout(() => {
      chrome.tabs.onUpdated.removeListener(listener);
      resolve();
    }, timeoutMs);

    function listener(updatedTabId, info) {
      if (updatedTabId === tabId && info.status === 'complete') {
        clearTimeout(timeout);
        chrome.tabs.onUpdated.removeListener(listener);
        // Beri sedikit masa tambahan untuk JS Threads sendiri selesai mount.
        setTimeout(resolve, 1500);
      }
    }
    chrome.tabs.onUpdated.addListener(listener);
  });
}

async function getLoggedInUsername(tabId) {
  try {
    const response = await sendToContentScript(tabId, { type: 'THREADPILOT_GET_USERNAME' });
    return response?.username ?? null;
  } catch (e) {
    return null;
  }
}

function sendToContentScript(tabId, message) {
  return new Promise((resolve, reject) => {
    const timeout = setTimeout(() => reject(new Error('Content script tidak respons (timeout).')), (THREADPILOT_CONFIG.ACTION_TIMEOUT_SECONDS + 5) * 1000);

    chrome.tabs.sendMessage(tabId, message, (response) => {
      clearTimeout(timeout);
      if (chrome.runtime.lastError) {
        reject(new Error(chrome.runtime.lastError.message));
        return;
      }
      resolve(response);
    });
  });
}
