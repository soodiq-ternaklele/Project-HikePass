// ============================================================
// HikePass - Mode Program (Week 13)
// Integrasi SPA HikePass utama dengan REST API Laravel:
// 1. Login JWT        : POST /api/login -> simpan Bearer token
// 2. GET Program      : GET /api/programs (Authorization: Bearer)
// 3. CRUD + Upload    : POST/PUT/DELETE dengan FormData + JWT
// 4. CORS             : origin http://localhost:3000 diizinkan di config/cors.php
// ============================================================

(function () {
  'use strict';

  const params = new URLSearchParams(window.location.search);
  const configuredOrigin = params.get('api') || window.HIKEPASS_API_ORIGIN || 'http://127.0.0.1:8000';
  const API_ORIGIN = configuredOrigin.replace(/\/+$/, '');
  const API_BASE_URL = `${API_ORIGIN}/api`;
  const STORAGE_BASE_URL = `${API_ORIGIN}/storage`;

  const TOKEN_KEY = 'hikepass_api_token';
  const USER_KEY = 'hikepass_api_user';
  const MAX_IMAGE_BYTES = 2048 * 1024;

  const state = {
    token: localStorage.getItem(TOKEN_KEY) || '',
    user: readStoredUser(),
    programs: [],
    editingId: null,
    existingImage: null,
    previewUrl: null,
    eventsBound: false,
  };

  const el = {};
  let alertTimer = null;

  function cacheElements() {
    el.apiOriginLabel = document.getElementById('program-api-origin-label');

    el.loginView = document.getElementById('program-login-view');
    el.loginForm = document.getElementById('program-login-form');
    el.loginEmail = document.getElementById('program-login-email');
    el.loginPassword = document.getElementById('program-login-password');
    el.loginError = document.getElementById('program-login-error');
    el.loginSubmit = document.getElementById('program-login-submit');

    el.appView = document.getElementById('program-app-view');
    el.userName = document.getElementById('program-user-name');
    el.refreshBtn = document.getElementById('program-refresh-btn');
    el.addBtn = document.getElementById('program-add-btn');
    el.logoutBtn = document.getElementById('program-logout-btn');
    el.alert = document.getElementById('program-alert');

    el.formPanel = document.getElementById('program-form-panel');
    el.formTitle = document.getElementById('program-form-title');
    el.programForm = document.getElementById('program-form');
    el.programNama = document.getElementById('program-nama');
    el.programDeskripsi = document.getElementById('program-deskripsi');
    el.programImage = document.getElementById('program-image');
    el.imageRequiredLabel = document.getElementById('program-image-required-label');
    el.imageHelp = document.getElementById('program-image-help');
    el.formImagePreview = document.getElementById('program-image-preview');
    el.formImageEmpty = document.getElementById('program-image-empty');
    el.formErrors = document.getElementById('program-form-errors');
    el.submitBtn = document.getElementById('program-submit-btn');
    el.resetBtn = document.getElementById('program-reset-btn');
    el.cancelBtn = document.getElementById('program-cancel-form-top');

    el.listStatus = document.getElementById('program-list-status');
    el.programList = document.getElementById('program-list');
  }

  // ================= HELPERS =================

  function readStoredUser() {
    try {
      return JSON.parse(localStorage.getItem(USER_KEY) || 'null');
    } catch (error) {
      return null;
    }
  }

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char];
    });
  }

  function setButtonLoading(button, loading, loadingText) {
    if (!button) {
      return;
    }

    if (loading) {
      if (!button.dataset.originalHtml) {
        button.dataset.originalHtml = button.innerHTML;
      }
      button.disabled = true;
      button.textContent = loadingText;
    } else {
      button.disabled = false;
      if (button.dataset.originalHtml) {
        button.innerHTML = button.dataset.originalHtml;
        delete button.dataset.originalHtml;
      }
    }
  }

  function showProgramAlert(message, type) {
    if (!el.alert) {
      return;
    }

    window.clearTimeout(alertTimer);
    el.alert.textContent = message;
    el.alert.className = `text-xs rounded-xl px-4 py-3 border ${
      type === 'error'
        ? 'bg-red-500/10 border-red-500/30 text-red-300'
        : 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300'
    }`;
    el.alert.classList.remove('hidden');

    alertTimer = window.setTimeout(function () {
      el.alert.classList.add('hidden');
    }, 4500);
  }

  function hideProgramAlert() {
    if (!el.alert) {
      return;
    }

    el.alert.classList.add('hidden');
    el.alert.textContent = '';
  }

  function showLoginError(message) {
    el.loginError.textContent = message;
    el.loginError.classList.remove('hidden');
  }

  function hideLoginError() {
    el.loginError.textContent = '';
    el.loginError.classList.add('hidden');
  }

  function showFormErrors(messages) {
    const list = (messages || []).filter(Boolean);
    if (!list.length) {
      hideFormErrors();
      return;
    }

    el.formErrors.innerHTML = list.length === 1
      ? escapeHtml(list[0])
      : `<ul class="list-disc pl-4 space-y-1">${list.map(function (message) {
          return `<li>${escapeHtml(message)}</li>`;
        }).join('')}</ul>`;
    el.formErrors.classList.remove('hidden');
  }

  function hideFormErrors() {
    el.formErrors.classList.add('hidden');
    el.formErrors.innerHTML = '';
  }

  function updateUserName() {
    if (!el.userName) {
      return;
    }

    if (state.user) {
      el.userName.textContent = `Login sebagai ${state.user.name || state.user.email} (${state.user.role || 'user'})`;
    } else {
      el.userName.textContent = '';
    }
  }

  function clearSession() {
    state.token = '';
    state.user = null;
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
    updateUserName();
  }

  function showLogin(message) {
    if (!el.loginView || !el.appView) {
      return;
    }

    el.appView.classList.add('hidden');
    el.loginView.classList.remove('hidden');
    updateUserName();
    hideProgramAlert();

    if (message) {
      showLoginError(message);
    } else {
      hideLoginError();
    }
  }

  function showApp() {
    if (!el.loginView || !el.appView) {
      return;
    }

    el.loginView.classList.add('hidden');
    el.appView.classList.remove('hidden');
    updateUserName();
  }

  function renderApiOrigin() {
    if (el.apiOriginLabel) {
      el.apiOriginLabel.textContent = API_ORIGIN;
    }
  }

  // ================= API REQUEST =================

  async function apiRequest(path, options) {
    const config = options || {};
    const headers = new Headers(config.headers || {});

    headers.set('Accept', 'application/json');
    if (state.token) {
      headers.set('Authorization', `Bearer ${state.token}`);
    }
    if (config.body && !(config.body instanceof FormData) && !headers.has('Content-Type')) {
      headers.set('Content-Type', 'application/json');
    }

    let response;

    try {
      response = await fetch(`${API_BASE_URL}${path}`, { ...config, headers });
    } catch (error) {
      const networkError = new Error(
        `Tidak dapat terhubung ke API (${API_ORIGIN}). Pastikan Laravel berjalan di port 8000 dan origin frontend diizinkan CORS.`
      );
      networkError.cause = error;
      throw networkError;
    }

    let payload = null;
    const raw = await response.text();

    if (raw) {
      try {
        payload = JSON.parse(raw);
      } catch (error) {
        payload = null;
      }
    }

    if (!response.ok) {
      const requestError = new Error(payload?.message || `Request gagal (HTTP ${response.status}).`);
      requestError.status = response.status;
      requestError.errors = payload?.errors || null;

      if (response.status === 401 && state.token) {
        clearSession();
        closeForm();
        showLogin('Sesi berakhir atau token tidak valid. Silakan login kembali.');
      }

      throw requestError;
    }

    return payload;
  }

  // ================= LOGIN / LOGOUT =================

  async function handleLogin(event) {
    event.preventDefault();
    hideLoginError();

    const email = el.loginEmail.value.trim();
    const password = el.loginPassword.value;

    if (!email || !password) {
      showLoginError('Email dan password wajib diisi.');
      return;
    }

    setButtonLoading(el.loginSubmit, true, 'Memproses...');

    try {
      const payload = await apiRequest('/login', {
        method: 'POST',
        body: JSON.stringify({ email, password }),
      });

      state.token = payload.access_token;
      state.user = payload.user || null;
      localStorage.setItem(TOKEN_KEY, state.token);
      localStorage.setItem(USER_KEY, JSON.stringify(state.user));

      el.loginForm.reset();
      showApp();
      showProgramAlert(`Selamat datang, ${state.user?.name || state.user?.email || 'pengguna'}!`, 'success');
      await loadPrograms();
    } catch (error) {
      showLoginError(error.message || 'Login gagal.');
    } finally {
      setButtonLoading(el.loginSubmit, false, 'Masuk');
    }
  }

  function handleLogout() {
    clearSession();
    closeForm();
    state.programs = [];
    el.programList.innerHTML = '';
    showLogin();
    if (typeof window.showToast === 'function') {
      window.showToast('Anda telah keluar dari Mode Program.', 'success');
    }
  }

  // ================= PROGRAM LIST =================

  async function loadPrograms() {
    el.listStatus.textContent = 'Memuat data program...';
    el.listStatus.classList.remove('hidden');
    el.programList.innerHTML = '';

    try {
      const payload = await apiRequest('/programs');
      state.programs = Array.isArray(payload?.data) ? payload.data : [];
      renderPrograms();
    } catch (error) {
      if (error.status === 401) {
        return;
      }
      el.listStatus.textContent = error.message || 'Gagal memuat data program.';
      el.listStatus.classList.remove('hidden');
    }
  }

  function renderPrograms() {
    if (!state.programs.length) {
      el.listStatus.textContent = 'Belum ada program. Klik "Tambah Program" untuk membuat data baru.';
      el.listStatus.classList.remove('hidden');
      el.programList.innerHTML = '';
      return;
    }

    el.listStatus.classList.add('hidden');
    el.programList.innerHTML = state.programs.map(function (program) {
      const imageUrl = program.image ? `${STORAGE_BASE_URL}/${encodeURI(program.image)}` : '';
      const cover = imageUrl
        ? `<img class="w-full h-44 object-cover bg-slate-900 border-b border-slate-700" src="${escapeHtml(imageUrl)}" alt="Gambar ${escapeHtml(program.nama)}" loading="lazy">`
        : `<div class="w-full h-44 grid place-items-center bg-slate-900 border-b border-slate-700 text-emerald-300/50 text-5xl font-extrabold" aria-hidden="true">${escapeHtml((program.nama || '?').charAt(0).toUpperCase())}</div>`;

      return `
        <article class="bg-slate-800 rounded-2xl overflow-hidden border border-slate-700 shadow-lg flex flex-col hover:border-emerald-500/50 transition duration-300" data-program-id="${escapeHtml(program.id)}">
          ${cover}
          <div class="p-4 flex-1 flex flex-col gap-2">
            <span class="self-start px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 text-[10px] font-bold uppercase tracking-wide border border-emerald-500/25">ID #${escapeHtml(program.id)}</span>
            <h3 class="text-lg font-bold text-white">${escapeHtml(program.nama)}</h3>
            <p class="text-slate-400 text-xs whitespace-pre-line break-words">${escapeHtml(program.deskripsi)}</p>
            <div class="flex gap-2 mt-auto pt-3">
              <button type="button" data-program-action="edit" data-program-id="${escapeHtml(program.id)}" class="btn-secondary flex-1 py-2 px-3 text-xs">
                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
              </button>
              <button type="button" data-program-action="delete" data-program-id="${escapeHtml(program.id)}" class="flex-1 py-2 px-3 rounded-xl bg-red-500/15 border border-red-500/30 text-red-300 hover:bg-red-500/25 text-xs font-semibold transition">
                <i class="fa-solid fa-trash-can mr-1"></i> Hapus
              </button>
            </div>
          </div>
        </article>`;
    }).join('');
  }

  // ================= FORM TAMBAH / EDIT =================

  function setPreview(url) {
    if (state.previewUrl) {
      URL.revokeObjectURL(state.previewUrl);
      state.previewUrl = null;
    }

    if (url) {
      el.formImagePreview.src = url;
      el.formImagePreview.classList.remove('hidden');
      el.formImageEmpty.classList.add('hidden');
    } else {
      el.formImagePreview.removeAttribute('src');
      el.formImagePreview.classList.add('hidden');
      el.formImageEmpty.classList.remove('hidden');
    }
  }

  function openForm(program) {
    state.editingId = program ? program.id : null;
    state.existingImage = program?.image || null;

    el.formTitle.textContent = program ? `Edit Program: ${program.nama}` : 'Tambah Program';
    el.programNama.value = program?.nama || '';
    el.programDeskripsi.value = program?.deskripsi || '';
    el.programImage.value = '';

    if (program) {
      el.imageRequiredLabel.textContent = '(opsional)';
      el.imageHelp.textContent = 'Biarkan kosong jika tidak ingin mengganti gambar. Format gambar maksimal 2 MB.';
    } else {
      el.imageRequiredLabel.textContent = '(wajib)';
      el.imageHelp.textContent = 'Format gambar (JPG, PNG, WEBP, GIF), maksimal 2 MB.';
    }

    hideFormErrors();
    setPreview(state.existingImage ? `${STORAGE_BASE_URL}/${encodeURI(state.existingImage)}` : '');

    el.formPanel.classList.remove('hidden');
    el.formPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    el.programNama.focus({ preventScroll: true });
  }

  function closeForm() {
    state.editingId = null;
    state.existingImage = null;
    el.programForm.reset();
    hideFormErrors();
    setPreview('');
    el.formPanel.classList.add('hidden');
  }

  function handleImageChange() {
    const file = el.programImage.files && el.programImage.files[0];

    if (!file) {
      setPreview(state.existingImage ? `${STORAGE_BASE_URL}/${encodeURI(state.existingImage)}` : '');
      return;
    }

    if (state.previewUrl) {
      URL.revokeObjectURL(state.previewUrl);
    }

    state.previewUrl = URL.createObjectURL(file);
    el.formImagePreview.src = state.previewUrl;
    el.formImagePreview.classList.remove('hidden');
    el.formImageEmpty.classList.add('hidden');
  }

  async function handleProgramSubmit(event) {
    event.preventDefault();
    hideFormErrors();

    const nama = el.programNama.value.trim();
    const deskripsi = el.programDeskripsi.value.trim();
    const file = el.programImage.files && el.programImage.files[0];
    const errors = [];

    if (!nama) {
      errors.push('Nama program wajib diisi.');
    } else if (nama.length > 100) {
      errors.push('Nama program maksimal 100 karakter.');
    }
    if (!deskripsi) {
      errors.push('Deskripsi wajib diisi.');
    }
    if (!state.editingId && !file) {
      errors.push('Gambar program wajib dipilih.');
    }
    if (file) {
      if (!file.type.startsWith('image/')) {
        errors.push('File harus berupa gambar (JPG, PNG, WEBP, atau GIF).');
      }
      if (file.size > MAX_IMAGE_BYTES) {
        errors.push('Ukuran gambar maksimal 2048 KB (2 MB).');
      }
    }

    if (errors.length) {
      showFormErrors(errors);
      return;
    }

    const formData = new FormData();
    formData.append('nama', nama);
    formData.append('deskripsi', deskripsi);
    if (file) {
      formData.append('image', file);
    }

    const isEditing = Boolean(state.editingId);
    const path = isEditing ? `/programs/${state.editingId}` : '/programs';

    // PHP tidak mem-parsing multipart pada PUT, jadi gunakan POST + _method=PUT.
    if (isEditing) {
      formData.append('_method', 'PUT');
    }

    setButtonLoading(el.submitBtn, true, isEditing ? 'Menyimpan perubahan...' : 'Menyimpan...');

    try {
      const payload = await apiRequest(path, { method: 'POST', body: formData });
      closeForm();
      showProgramAlert(
        payload?.message || (isEditing ? 'Program berhasil diperbarui.' : 'Program berhasil ditambahkan.'),
        'success'
      );
      await loadPrograms();
    } catch (error) {
      if (error.status === 401) {
        return;
      }
      if (error.errors) {
        showFormErrors(Object.values(error.errors).flat());
      } else {
        showFormErrors([error.message]);
      }
    } finally {
      setButtonLoading(el.submitBtn, false, 'Simpan Program');
    }
  }

  // ================= DELETE =================

  async function handleListClick(event) {
    const button = event.target.closest('button[data-program-action]');

    if (!button) {
      return;
    }

    const id = button.dataset.programId;
    const program = state.programs.find(function (item) {
      return String(item.id) === String(id);
    });

    if (!program) {
      return;
    }

    if (button.dataset.programAction === 'edit') {
      openForm(program);
      return;
    }

    if (button.dataset.programAction === 'delete') {
      if (!window.confirm(`Hapus program "${program.nama}"?`)) {
        return;
      }

      button.disabled = true;

      try {
        const payload = await apiRequest(`/programs/${id}`, { method: 'DELETE' });
        if (String(state.editingId) === String(id)) {
          closeForm();
        }
        showProgramAlert(payload?.message || 'Program berhasil dihapus.', 'success');
        await loadPrograms();
      } catch (error) {
        if (error.status !== 401) {
          showProgramAlert(error.message || 'Gagal menghapus program.', 'error');
        }
      } finally {
        button.disabled = false;
      }
    }
  }

  // ================= INIT =================

  function bindEvents() {
    if (state.eventsBound || !el.loginForm) {
      return;
    }

    state.eventsBound = true;

    el.loginForm.addEventListener('submit', handleLogin);
    el.logoutBtn.addEventListener('click', handleLogout);

    el.refreshBtn.addEventListener('click', function () {
      loadPrograms();
    });

    el.addBtn.addEventListener('click', function () {
      openForm(null);
    });

    el.programForm.addEventListener('submit', handleProgramSubmit);
    el.programImage.addEventListener('change', handleImageChange);

    el.resetBtn.addEventListener('click', closeForm);
    el.cancelBtn.addEventListener('click', closeForm);

    el.programList.addEventListener('click', handleListClick);
  }

  async function enterProgramMode() {
    cacheElements();
    renderApiOrigin();
    bindEvents();

    if (!state.token) {
      showLogin();
      return;
    }

    if (state.user) {
      showApp();
      await loadPrograms();
      return;
    }

    try {
      const payload = await apiRequest('/me');
      state.user = payload?.data || payload?.user || null;
      localStorage.setItem(USER_KEY, JSON.stringify(state.user));
      showApp();
      await loadPrograms();
    } catch (error) {
      if (error.status !== 401) {
        showLogin(error.message || 'Gagal memverifikasi sesi login.');
      }
    }
  }

  function initProgramModule() {
    cacheElements();
    renderApiOrigin();
    bindEvents();
    showLogin();
  }

  window.HikePassProgram = {
    onEnter: enterProgramMode,
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProgramModule);
  } else {
    initProgramModule();
  }
})();
