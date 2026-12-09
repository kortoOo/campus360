(() => {
  'use strict';

  /* ---------- Helpers ---------- */
  const toastEl = document.getElementById('toast');
  let timer;
  function toast(text) {
    toastEl.textContent = text;
    toastEl.classList.add('show');
    clearTimeout(timer);
    timer = setTimeout(() => toastEl.classList.remove('show'), 2800);
  }
  const badge = (text, tone) => {
    const s = document.createElement('span');
    s.className = 'badge ' + tone; s.textContent = text; return s;
  };
  const stockBadge = (stock, reorder) =>
    stock === 0 ? badge('Out of stock', 'bad') : stock < reorder ? badge('Low stock', 'warn') : badge('In stock', 'good');

  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const csrfHeader = document.querySelector('meta[name="csrf-header"]')?.content || 'X-CSRF-TOKEN';

  /** Every stock change goes to the server (one endpoint). */
  async function post(data) {
    try {
      const res = await fetch(document.body.dataset.stockUrl, {
        method: 'POST',
        body: new URLSearchParams(data),
        headers: { 'X-Requested-With': 'XMLHttpRequest', [csrfHeader]: csrfMeta.content },
      });
      const json = await res.json();
      if (json.csrf) csrfMeta.content = json.csrf;
      return json;
    } catch {
      return { success: false, message: 'Could not reach the server. Check your connection and try again.' };
    }
  }

  /* ---------- Scan page: every scan adds 1 piece ---------- */
  const scanForm = document.getElementById('scanForm');
  if (scanForm) {
    const input = document.getElementById('scanInput');
    const result = document.getElementById('scanResult');
    const log = document.getElementById('scanLog');
    const count = document.getElementById('scanCount');
    const regForm = document.getElementById('registerForm');
    let scanned = 0, pendingCode = '';

    const flash = (text, tone) => { result.className = 'scan-result ' + tone; result.textContent = text; };
    const refocus = () => { if (regForm.hidden) input.focus(); };

    function addLog(item, added) {
      log.querySelector('.empty')?.remove();
      const tr = log.insertRow(0);
      [new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }), item.name, item.size, '+' + added, item.stock]
        .forEach(v => (tr.insertCell().textContent = v));
      scanned += added; count.textContent = scanned;
    }

    async function handle(code) {
      code = code.trim().toUpperCase();
      if (!code) return;
      input.value = '';
      const res = await post({ action: 'receive', code, qty: 1 });
      if (res.unknown) {
        pendingCode = res.code;
        flash(res.message, 'warn');
        regForm.hidden = false;
        regForm.item.focus();
        return;
      }
      flash(res.message, res.success ? 'good' : 'bad');
      if (res.success) addLog(res.item, 1);
      refocus();
    }

    scanForm.addEventListener('submit', e => { e.preventDefault(); handle(input.value); });
    input.addEventListener('blur', () => setTimeout(refocus, 150)); // keep the scanner's focus on the box

    regForm.addEventListener('submit', async e => {
      e.preventDefault();
      const f = Object.fromEntries(new FormData(regForm));
      const res = await post({ action: 'register', code: pendingCode, ...f });
      flash(res.message, res.success ? 'good' : 'bad');
      if (res.success) {
        addLog(res.item, +f.stock || 0);
        regForm.reset(); regForm.hidden = true; pendingCode = '';
        input.focus();
      }
    });
    document.getElementById('regCancel').addEventListener('click', () => {
      regForm.reset(); regForm.hidden = true; pendingCode = '';
      flash('Cancelled. Scan the next item.', '');
      input.focus();
    });

    input.focus();
  }

  /* ---------- Uniform inventory page ---------- */
  const stockBody = document.getElementById('stockBody');
  if (stockBody) {
    function refreshRow(row) {
      row.querySelector('.n').textContent = row.dataset.stock;
      row.querySelector('.st').replaceChildren(stockBadge(+row.dataset.stock, +row.dataset.reorder));
      row.querySelector('[data-adj="-1"]').disabled = +row.dataset.stock === 0;
    }
    function refreshStats() {
      const rows = [...stockBody.rows];
      const set = (id, v) => (document.getElementById(id).textContent = v);
      const st = r => (+r.dataset.stock === 0 ? 'out' : +r.dataset.stock < +r.dataset.reorder ? 'low' : 'ok');
      set('statTotal', rows.reduce((a, r) => a + +r.dataset.stock, 0));
      set('statLines', rows.length);
      set('statLow', rows.filter(r => st(r) === 'low').length);
      set('statOut', rows.filter(r => st(r) === 'out').length);
    }

    stockBody.addEventListener('click', async e => {
      const b = e.target.closest('[data-adj]');
      if (!b) return;
      const row = b.closest('tr'), d = +b.dataset.adj;
      const res = await post({ action: d < 0 ? 'issue' : 'receive', code: row.dataset.code, qty: Math.abs(d) });
      toast(res.message);
      if (res.success) { row.dataset.stock = res.item.stock; refreshRow(row); refreshStats(); }
    });

    document.getElementById('search').addEventListener('input', e => {
      const q = e.target.value.trim().toLowerCase();
      [...stockBody.rows].forEach(r => (r.hidden = q && !r.textContent.toLowerCase().includes(q)));
    });

    document.getElementById('addForm').addEventListener('submit', async e => {
      e.preventDefault();
      const f = Object.fromEntries(new FormData(e.target));
      const res = await post({ action: 'register', code: f.barcode || '', item: f.item, size: f.size, stock: f.stock, reorder: f.reorder });
      toast(res.message);
      if (!res.success) return;
      const it = res.item, row = stockBody.rows[0].cloneNode(true);
      row.dataset.stock = it.stock; row.dataset.reorder = it.reorder; row.dataset.code = it.code;
      row.cells[0].textContent = it.name; row.cells[1].textContent = it.size;
      row.cells[2].replaceChildren(Object.assign(document.createElement('a'),
        { textContent: it.code, href: stockBody.dataset.itemUrl + '/' + encodeURIComponent(it.code) }));
      row.cells[4].textContent = it.reorder;
      stockBody.prepend(row); refreshRow(row); refreshStats();
      e.target.reset();
    });

    [...stockBody.rows].forEach(refreshRow); refreshStats();
  }

  /* ---------- Item detail page: issue / receive ---------- */
  const box = document.getElementById('itemBox');
  if (box) {
    const show = () => {
      document.getElementById('itemStock').textContent = box.dataset.stock;
      document.getElementById('itemStatus').replaceChildren(stockBadge(+box.dataset.stock, +box.dataset.reorder));
    };
    box.addEventListener('click', async e => {
      const b = e.target.closest('[data-item-act]');
      if (!b) return;
      const qty = Math.max(1, parseInt(document.getElementById('qtyInput').value, 10) || 1);
      const res = await post({ action: b.dataset.itemAct, code: box.dataset.code, qty });
      toast(res.message);
      if (res.success) { box.dataset.stock = res.item.stock; show(); }
    });
    show();
  }

  /* ---------- ID renewal page ---------- */
  const renewBody = document.getElementById('renewBody');
  if (renewBody) {
    const tones = { Pending: 'warn', Approved: 'info', 'Ready for pickup': 'good', Released: '', Rejected: 'bad' };
    const next = { approve: 'Approved', reject: 'Rejected', ready: 'Ready for pickup', release: 'Released' };
    const actions = {
      Pending: [['approve', 'Approve'], ['reject', 'Reject', 'danger']],
      Approved: [['ready', 'Mark ready']],
      'Ready for pickup': [['release', 'Release ID']],
    };
    function refreshRow(row) {
      const s = row.dataset.status;
      row.querySelector('.st').replaceChildren(badge(s, tones[s]));
      const cell = row.querySelector('.act');
      cell.replaceChildren(...(actions[s] || []).map(([act, text, cls]) => {
        const b = document.createElement('button');
        b.type = 'button'; b.className = 'btn-sm ' + (cls || ''); b.dataset.act = act; b.textContent = text; return b;
      }));
      if (!actions[s]) cell.textContent = '—';
    }
    function refreshStats() {
      const c = s => [...renewBody.rows].filter(r => r.dataset.status === s).length;
      cPending.textContent = c('Pending'); cApproved.textContent = c('Approved');
      cReady.textContent = c('Ready for pickup'); cReleased.textContent = c('Released');
    }
    function applyFilter() {
      const f = statusFilter.value;
      [...renewBody.rows].forEach(r => (r.hidden = f && r.dataset.status !== f));
    }

    renewBody.addEventListener('click', e => {
      const b = e.target.closest('[data-act]');
      if (!b) return;
      const row = b.closest('tr'), act = b.dataset.act, id = row.cells[0].textContent;
      if (act === 'approve' && row.dataset.paid === '0') return toast(`${id} is unpaid. Payment is required before approval.`);
      row.dataset.status = next[act];
      refreshRow(row); refreshStats(); applyFilter();
      toast(`${id} is now: ${next[act]}.`);
    });
    statusFilter.addEventListener('change', applyFilter);

    [...renewBody.rows].forEach(refreshRow); refreshStats();
  }
})();