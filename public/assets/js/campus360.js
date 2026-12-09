(() => {
  'use strict';

  /* ---------- Auth modal ---------- */
  const modal = document.getElementById('authModal');
  const msg = document.getElementById('authMsg');
  const forms = { login: document.getElementById('loginForm'), register: document.getElementById('registerForm') };
  const tabs = modal ? modal.querySelectorAll('.tabs [data-tab]') : [];

  function clearMessages() {
    msg.className = 'msg'; msg.textContent = '';
    modal.querySelectorAll('.err').forEach(e => (e.textContent = ''));
    modal.querySelectorAll('input.invalid').forEach(i => i.classList.remove('invalid'));
  }

  function showTab(name) {
    Object.entries(forms).forEach(([k, f]) => (f.hidden = k !== name));
    tabs.forEach(t => t.setAttribute('aria-selected', t.dataset.tab === name));
    clearMessages();
  }
  function openAuth(tab) { showTab(tab); modal.showModal(); forms[tab].querySelector('input')?.focus(); }

  document.querySelectorAll('[data-open-auth]').forEach(b => b.addEventListener('click', () => openAuth(b.dataset.openAuth)));
  modal?.addEventListener('click', e => {
    if (e.target.closest('[data-close-auth]') || e.target === modal) modal.close();
    const t = e.target.closest('[data-tab]');
    if (t) showTab(t.dataset.tab);
  });

  /* ---------- Show / hide password ---------- */
  modal?.addEventListener('change', e => {
    if (!e.target.matches('[data-show-pw]')) return;
    e.target.closest('form')
      .querySelectorAll('input[name="password"], input[name="confirm"]')
      .forEach(i => (i.type = e.target.checked ? 'text' : 'password'));
  });

  /* ---------- Submit via fetch (CSRF-aware) ---------- */
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const csrfHeader = document.querySelector('meta[name="csrf-header"]')?.content || 'X-CSRF-TOKEN';

  Object.entries(forms).forEach(([name, form]) => {
    form?.addEventListener('submit', async e => {
      e.preventDefault();
      clearMessages();
      const btn = form.querySelector('button[type="submit"]');
      const label = btn.textContent;
      btn.disabled = true; btn.textContent = 'Please wait…';

      try {
        const res = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { 'X-Requested-With': 'XMLHttpRequest', [csrfHeader]: csrfMeta.content },
        });
        const data = await res.json();
        if (data.csrf) csrfMeta.content = data.csrf;

        msg.className = 'msg ' + (data.success ? 'ok' : 'bad');
        msg.textContent = data.message;

        Object.entries(data.errors || {}).forEach(([field, text]) => {
          const slot = form.querySelector(`[data-err="${field}"]`);
          if (slot) slot.textContent = text;
          form.querySelector(`[name="${field}"]`)?.classList.add('invalid');
        });

        if (data.success) {
          form.reset();
          if (name === 'login') setTimeout(() => (data.redirect ? (location.href = data.redirect) : location.reload()), 700);
          else setTimeout(() => showTab('login'), 900);
        }
      } catch {
        msg.className = 'msg bad';
        msg.textContent = 'Could not reach the server. Check your connection and try again.';
      } finally {
        btn.disabled = false; btn.textContent = label;
      }
    });
  });
})();