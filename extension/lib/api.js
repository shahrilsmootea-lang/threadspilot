// Wrapper panggilan API backend ThreadPilot + urus token dalam chrome.storage.local.
// Guna dalam background.js & popup/popup.js (importScripts / <script> biasa).

const THREADPILOT_API = {
  async getToken() {
    const { threadpilot_token: token } = await chrome.storage.local.get('threadpilot_token');
    return token ?? null;
  },

  async setToken(token) {
    await chrome.storage.local.set({ threadpilot_token: token });
  },

  async clearToken() {
    await chrome.storage.local.remove(['threadpilot_token', 'threadpilot_user']);
  },

  async getStoredUser() {
    const { threadpilot_user: user } = await chrome.storage.local.get('threadpilot_user');
    return user ?? null;
  },

  async request(path, options = {}) {
    const token = await this.getToken();
    const headers = {
      Accept: 'application/json',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...(options.headers ?? {}),
    };

    const response = await fetch(`${THREADPILOT_CONFIG.API_BASE_URL}${path}`, {
      ...options,
      headers,
      body: options.body ? JSON.stringify(options.body) : undefined,
    });

    if (response.status === 401) {
      // Token tak sah/dah revoke — bersihkan supaya popup papar skrin login semula.
      await this.clearToken();
    }

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
      const message = data.message || data.errors ? JSON.stringify(data.errors ?? data.message) : `HTTP ${response.status}`;
      throw new Error(message);
    }

    return data;
  },

  async login(email, password) {
    const data = await this.request('/auth/token', {
      method: 'POST',
      body: { email, password, device_name: 'chrome-extension' },
    });

    await this.setToken(data.token);
    await chrome.storage.local.set({ threadpilot_user: data.user });

    return data.user;
  },

  async logout() {
    try {
      await this.request('/auth/logout', { method: 'POST' });
    } catch (e) {
      // Token mungkin dah tak sah — tak apa, kita bersihkan tempatan juga.
    }
    await this.clearToken();
  },

  async me() {
    return this.request('/me');
  },

  async postsDue(threadsUsername) {
    const data = await this.request(`/posts/due?threads_username=${encodeURIComponent(threadsUsername)}`);
    return data.posts;
  },

  async postsUpcoming() {
    const data = await this.request('/posts/upcoming');
    return data.posts;
  },

  async claimPost(postId) {
    return this.request(`/posts/${postId}/claim`, { method: 'POST' });
  },

  async markPosted(postId, threadsPostId) {
    return this.request(`/posts/${postId}/mark-posted`, {
      method: 'POST',
      body: { threads_post_id: threadsPostId ?? null },
    });
  },

  async markFailed(postId, reason) {
    return this.request(`/posts/${postId}/mark-failed`, {
      method: 'POST',
      body: { reason },
    });
  },

  async postMedia(postId) {
    const data = await this.request(`/posts/${postId}/media`);
    return data.media;
  },
};

if (typeof self !== 'undefined') {
  self.THREADPILOT_API = THREADPILOT_API;
}
