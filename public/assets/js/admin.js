(() => {
  'use strict';
  const toast = document.getElementById('toast');
  const badge = document.getElementById('statusBadge');
  let timer;

  function show(text) {
    toast.textContent = text;
    toast.classList.add('show');
    clearTimeout(timer);
    timer = setTimeout(() => toast.classList.remove('show'), 2600);
  }

  document.addEventListener('click', e => {
    const b = e.target.closest('[data-msg]');
    if (!b) return;
    show(b.dataset.msg);
    if (b.dataset.status && badge) {
      badge.textContent = b.dataset.status;
      badge.className = 'badge ' + (b.dataset.tone || 'good');
    }
  });
})();