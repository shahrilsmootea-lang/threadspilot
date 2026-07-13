// Padan dengan skip-reason string dalam background.js#pollAndProcessOne() — mesej Bahasa
// Melayu ringkas supaya user (bukan hanya developer) nampak sebab sebenar, bukan "tiada post" generik.
const SKIP_REASON_LABELS = {
  'no-token': 'Sesi log masuk tidak sah — log masuk semula.',
  'no-threads-tab': 'Tiada tab Threads dijumpai/dibuka.',
  'not-logged-in': 'Tidak dapat kesan akaun Threads dalam tab (refresh tab Threads & cuba lagi).',
  'nothing-due': 'Tiada post yang sampai masa buat sekarang.',
  'claim-conflict': 'Post ni sedang diproses sesi lain — cuba lagi sebentar.',
};

const loginView = document.getElementById('login-view');
const appView = document.getElementById('app-view');
const statusDot = document.getElementById('status-dot');

document.addEventListener('DOMContentLoaded', init);

async function init() {
  const token = await THREADPILOT_API.getToken();
  if (token) {
    await showAppView();
  } else {
    showLoginView();
  }
}

function showLoginView() {
  loginView.classList.remove('hidden');
  appView.classList.add('hidden');
  statusDot.className = 'status-dot status-dot--unknown';
}

async function showAppView() {
  loginView.classList.add('hidden');
  appView.classList.remove('hidden');

  document.getElementById('dashboard-link').href = dashboardBaseUrl();

  try {
    const me = await THREADPILOT_API.me();
    renderUser(me);
    statusDot.className = me.threads_accounts.length > 0 ? 'status-dot status-dot--ok' : 'status-dot status-dot--off';
  } catch (e) {
    // Token dah tak sah — request() dah auto-clear, kembali ke login.
    showLoginView();
    return;
  }

  await loadUpcoming();
}

function dashboardBaseUrl() {
  return THREADPILOT_CONFIG.API_BASE_URL.replace(/\/api\/v1$/, '/dashboard');
}

function renderUser(me) {
  document.getElementById('user-name').textContent = me.name;

  const accountsEl = document.getElementById('threads-accounts');
  accountsEl.innerHTML = '';

  if (me.threads_accounts.length === 0) {
    accountsEl.innerHTML = '<div class="empty">Tiada akaun Threads disambung. Sambung di dashboard web.</div>';
    return;
  }

  me.threads_accounts.forEach((acc) => {
    const row = document.createElement('div');
    row.className = 'account-row';
    row.innerHTML = `<span class="dot"></span><span>${escapeHtml(acc.username)}</span>`;
    accountsEl.appendChild(row);
  });
}

async function loadUpcoming() {
  const listEl = document.getElementById('upcoming-list');

  try {
    const posts = await THREADPILOT_API.postsUpcoming();

    if (posts.length === 0) {
      listEl.innerHTML = '<div class="empty">Tiada post akan datang.</div>';
      return;
    }

    listEl.innerHTML = posts.map((post) => {
      const badgeClass = post.status === 'menghantar' ? 'badge--menghantar' : 'badge--dijadual';
      const badgeLabel = post.status === 'menghantar' ? 'Menghantar' : 'Dijadual';
      const time = post.scheduled_at ? new Date(post.scheduled_at).toLocaleString('ms-MY', { dateStyle: 'short', timeStyle: 'short' }) : '';

      return `
        <div class="upcoming-item">
          <div class="title">${escapeHtml(truncate(post.caption, 40))}<span class="badge ${badgeClass}">${badgeLabel}</span></div>
          <div class="time">${escapeHtml(time)}</div>
        </div>
      `;
    }).join('');
  } catch (e) {
    listEl.innerHTML = '<div class="empty">Gagal muatkan senarai post.</div>';
  }
}

document.getElementById('login-button').addEventListener('click', async () => {
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  const errorEl = document.getElementById('login-error');
  const button = document.getElementById('login-button');

  errorEl.classList.add('hidden');
  button.textContent = 'Log masuk...';
  button.disabled = true;

  try {
    await THREADPILOT_API.login(email, password);
    await showAppView();
  } catch (e) {
    errorEl.textContent = 'Log masuk gagal — semak email/kata laluan anda.';
    errorEl.classList.remove('hidden');
  } finally {
    button.textContent = 'Log Masuk';
    button.disabled = false;
  }
});

document.getElementById('logout-button').addEventListener('click', async () => {
  await THREADPILOT_API.logout();
  showLoginView();
});

document.getElementById('post-now-button').addEventListener('click', async () => {
  const button = document.getElementById('post-now-button');
  const statusEl = document.getElementById('post-now-status');

  button.disabled = true;
  button.textContent = 'Menyemak...';
  statusEl.classList.add('hidden');

  chrome.runtime.sendMessage({ type: 'THREADPILOT_MANUAL_POLL' }, async (response) => {
    button.disabled = false;
    button.textContent = 'Post Sekarang';
    statusEl.classList.remove('hidden');

    if (!response?.ok) {
      statusEl.textContent = `Ralat: ${response?.error ?? 'tidak diketahui'}`;
    } else if (response.result?.posted) {
      statusEl.textContent = 'Post berjaya dihantar! 🎉';
      await loadUpcoming();
    } else if (response.result?.failed) {
      statusEl.textContent = `Gagal: ${response.result.reason ?? 'lihat dashboard untuk butiran'}`;
    } else if (response.result?.skipped) {
      // Papar sebab sebenar (bukan mesej generik) — penting untuk debug: token/tab/login/claim.
      statusEl.textContent = `${SKIP_REASON_LABELS[response.result.skipped] ?? response.result.skipped}`;
    } else {
      statusEl.textContent = 'Tiada post yang sampai masa buat sekarang.';
    }
  });
});

function truncate(str, len) {
  if (!str) return '';
  return str.length > len ? str.slice(0, len) + '…' : str;
}

function escapeHtml(str) {
  const div = document.createElement('div');
  div.textContent = str ?? '';
  return div.innerHTML;
}
