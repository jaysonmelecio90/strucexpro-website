/* PharmaPOS v2 — app.js */
'use strict';

// ── Clock ────────────────────────────────────────────────────
(function tick() {
  const el = document.getElementById('clock');
  if (el) el.textContent = new Date().toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
  setTimeout(tick, 1000);
})();

// ── Sidebar Toggle ───────────────────────────────────────────
document.getElementById('menuToggle')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
});
document.addEventListener('click', e => {
  const sb = document.getElementById('sidebar');
  if (sb?.classList.contains('open') && !sb.contains(e.target) && e.target.id !== 'menuToggle') {
    sb.classList.remove('open');
  }
});

// ── Tabs ─────────────────────────────────────────────────────
document.querySelectorAll('[data-tab]').forEach(btn => {
  btn.addEventListener('click', () => {
    const group = btn.closest('[data-tabs]') || document;
    group.querySelectorAll('[data-tab]').forEach(b => b.classList.remove('on'));
    group.querySelectorAll('[data-pane]').forEach(p => p.classList.remove('on'));
    btn.classList.add('on');
    document.getElementById(btn.dataset.tab)?.classList.add('on');
  });
});

// ── Modals ───────────────────────────────────────────────────
function openModal(id) {
  const m = document.getElementById(id);
  if (!m) return;
  m.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeModal(id) {
  document.getElementById(id)?.classList.remove('open');
  document.body.style.overflow = '';
}
document.querySelectorAll('.modal-bg').forEach(bg => {
  bg.addEventListener('click', e => { if (e.target === bg) closeModal(bg.id); });
});

// ── Alert auto-hide ──────────────────────────────────────────
document.querySelectorAll('.alert').forEach(a => setTimeout(() => {
  a.style.transition = 'opacity .5s'; a.style.opacity = '0';
  setTimeout(() => a.remove(), 500);
}, 4500));

// ── Table Search ─────────────────────────────────────────────
document.querySelectorAll('[data-search]').forEach(inp => {
  inp.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    const target = document.querySelector(this.dataset.search);
    if (!target) return;
    target.querySelectorAll('tbody tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
});

// ── Confirm Delete ───────────────────────────────────────────
function confirmDelete(url, msg = 'Delete this record?') {
  return Swal.fire({
    title: msg, text: 'This action cannot be undone.',
    icon: 'warning', showCancelButton: true,
    confirmButtonColor: '#ef4444', confirmButtonText: 'Delete',
    cancelButtonText: 'Cancel'
  }).then(r => { if (r.isConfirmed && url) window.location = url; return r.isConfirmed; });
}

// ── Void Sale ────────────────────────────────────────────────
function confirmVoid(form) {
  Swal.fire({ title:'Void this sale?', text:'Stock will be restored.', icon:'warning', showCancelButton:true, confirmButtonColor:'#ef4444', confirmButtonText:'Void Sale' })
    .then(r => { if (r.isConfirmed) form.submit(); });
  return false;
}

// ── Currency formatting ──────────────────────────────────────
const SYM = document.getElementById('_sym')?.value || 'PHP ';
function money(n) { return SYM + (+n).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g,','); }
function esc(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

// ── POS ──────────────────────────────────────────────────────
const POS = {
  items: [],
  discount: { type: 'fixed', value: 0, amount: 0 },
  taxRate: parseFloat(document.getElementById('_tax')?.value || 0),

  add(id, name, price, stock, rx) {
    if (stock <= 0) {
      Swal.fire({ icon:'warning', title:'Out of Stock', text:'This item has no available stock.', timer:2000, showConfirmButton:false });
      return;
    }
    const ex = this.items.find(i => i.id === id);
    if (ex) {
      if (ex.qty >= stock) { Swal.fire({ icon:'warning', title:'Max stock reached', timer:1500, showConfirmButton:false }); return; }
      ex.qty++;
    } else {
      this.items.push({ id, name, price, stock, qty: 1, rx });
      if (rx) Swal.fire({ icon:'info', title:'Prescription Required', text:'Ensure a valid Rx is on file.', timer:2200, showConfirmButton:false });
    }
    this.render();
  },

  remove(id) { this.items = this.items.filter(i => i.id !== id); this.render(); },

  setQty(id, qty) {
    const item = this.items.find(i => i.id === id);
    if (!item) return;
    qty = parseInt(qty);
    if (!qty || qty <= 0) { this.remove(id); return; }
    item.qty = Math.min(qty, item.stock);
    this.render();
  },

  clear() {
    if (!this.items.length) return;
    Swal.fire({ title:'Clear cart?', icon:'question', showCancelButton:true, confirmButtonColor:'#0d9488' })
      .then(r => { if (r.isConfirmed) { this.items = []; this.discount = { type:'fixed', value:0, amount:0 }; this.render(); } });
  },

  subtotal() { return this.items.reduce((s,i) => s + i.price * i.qty, 0); },
  total()    { const sub = this.subtotal(); const tax = this.taxRate ? sub * this.taxRate / 100 : 0; return Math.max(0, sub - this.discount.amount + tax); },

  applyDiscount() {
    const type  = document.getElementById('discType')?.value || 'fixed';
    const val   = parseFloat(document.getElementById('discVal')?.value || 0);
    const sub   = this.subtotal();
    const amount = type === 'percent' ? sub * Math.min(val, 100) / 100 : Math.min(val, sub);
    this.discount = { type, value: val, amount };
    this.render();
  },

  checkout() {
    if (!this.items.length) { Swal.fire({ icon:'warning', title:'Cart is empty', timer:1500, showConfirmButton:false }); return; }
    const total = this.total();
    document.getElementById('_cartJson').value  = JSON.stringify(this.items);
    document.getElementById('_discAmt').value   = this.discount.amount;
    document.getElementById('_discType').value  = this.discount.type;
    document.getElementById('_discVal2').value  = this.discount.value;
    document.getElementById('_total').value     = total;
    document.getElementById('coTotal').textContent = money(total);
    document.getElementById('coChange').textContent = money(0);
    document.getElementById('coPaid').value = '';
    openModal('checkoutModal');
  },

  calcChange() {
    const paid  = parseFloat(document.getElementById('coPaid')?.value || 0);
    const total = this.total();
    const change = paid - total;
    const el = document.getElementById('coChange');
    if (el) {
      el.textContent = money(Math.max(0, change));
      el.style.color = change >= 0 ? 'var(--success)' : 'var(--danger)';
    }
  },

  quickPay(n) {
    const inp = document.getElementById('coPaid');
    if (inp) { inp.value = n === 'exact' ? this.total().toFixed(2) : n; this.calcChange(); }
  },

  render() {
    const list  = document.getElementById('cartList');
    const empty = document.getElementById('cartEmpty');
    if (!list) return;

    if (!this.items.length) {
      list.innerHTML = '';
      if (empty) empty.style.display = 'flex';
      ['cartSub','cartDisc','cartTax','cartTotal'].forEach(id => {
        const el = document.getElementById(id); if (el) el.textContent = money(0);
      });
      return;
    }

    if (empty) empty.style.display = 'none';

    list.innerHTML = this.items.map(item => `
      <div class="cart-row">
        <div class="cr-name">
          <div class="cr-nm">${esc(item.name)}</div>
          <div class="cr-unit">${money(item.price)} each</div>
        </div>
        <div class="qty-ctl">
          <button class="qty-btn" onclick="POS.setQty(${item.id}, ${item.qty-1})">&minus;</button>
          <input class="qty-val" type="number" value="${item.qty}" min="1" max="${item.stock}"
            onchange="POS.setQty(${item.id}, this.value)">
          <button class="qty-btn" onclick="POS.setQty(${item.id}, ${item.qty+1})">+</button>
        </div>
        <div class="cr-total">${money(item.price * item.qty)}</div>
        <button class="cr-remove" onclick="POS.remove(${item.id})" title="Remove"><i class="fa-solid fa-xmark"></i></button>
      </div>
    `).join('');

    const sub  = this.subtotal();
    const tax  = this.taxRate ? sub * this.taxRate / 100 : 0;
    const disc = this.discount.amount;
    const tot  = this.total();

    const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = money(val); };
    set('cartSub',  sub);
    set('cartDisc', disc);
    set('cartTax',  tax);
    set('cartTotal', tot);
  }
};

// ── Product Filter ───────────────────────────────────────────
let _activecat = 'all';

function setCat(val) {
  _activecat = val;
  document.querySelectorAll('.cat-pill').forEach(p => p.classList.toggle('on', p.dataset.val === val));
  filterProds();
}

function filterProds() {
  const q = (document.getElementById('prodSearch')?.value || '').toLowerCase();
  document.querySelectorAll('.prod-card').forEach(c => {
    const name = c.dataset.name || '';
    const cat  = c.dataset.cat  || '';
    const show = (!q || name.includes(q)) && (_activecat === 'all' || cat === _activecat);
    c.style.display = show ? '' : 'none';
  });
}

// ── Print Receipt ────────────────────────────────────────────
function printReceipt() {
  const html = document.getElementById('receiptHtml')?.innerHTML;
  if (!html) return;
  const w = window.open('','_blank','width=360,height=650');
  w.document.write(`<!DOCTYPE html><html><head><title>Receipt</title>
    <style>body{font-family:'Courier New',monospace;font-size:13px;padding:20px;margin:0}
    .rcp-hdr{text-align:center;border-bottom:1px dashed #ccc;padding-bottom:10px;margin-bottom:10px}
    .rcp-row{display:flex;justify-content:space-between;margin-bottom:4px;font-size:12.5px}
    .rcp-total{border-top:1px dashed #ccc;padding-top:8px;margin-top:8px;font-weight:700;font-size:15px;display:flex;justify-content:space-between}
    .rcp-ftr{text-align:center;border-top:1px dashed #ccc;padding-top:10px;margin-top:10px;font-size:11px;color:#666}
    </style></head><body onload="window.print();window.close()">${html}</body></html>`);
  w.document.close();
}

// ── Dynamically add purchase rows ────────────────────────────
let poRowIdx = 1;
function addPORow() {
  const tbl = document.getElementById('poItemsTable');
  if (!tbl) return;
  const products = JSON.parse(document.getElementById('_productsJson')?.value || '[]');
  const opts = products.map(p => `<option value="${p.id}" data-cost="${p.cost_price}">${esc(p.name)}</option>`).join('');
  const tr = document.createElement('tr');
  tr.dataset.idx = poRowIdx;
  tr.innerHTML = `
    <td><select name="items[${poRowIdx}][product_id]" class="form-select po-prod" onchange="updatePOCost(this)" required>
      <option value="">-- Select --</option>${opts}</select></td>
    <td><input type="text" name="items[${poRowIdx}][batch_no]" class="form-control" placeholder="Batch#"></td>
    <td><input type="date" name="items[${poRowIdx}][expiry_date]" class="form-control"></td>
    <td><input type="number" name="items[${poRowIdx}][quantity]" class="form-control po-qty" min="1" value="1" onchange="calcPORow(this)" required></td>
    <td><input type="number" name="items[${poRowIdx}][cost]" class="form-control po-cost" step="0.01" min="0" value="0" onchange="calcPORow(this)" required></td>
    <td class="po-sub fw7">PHP 0.00</td>
    <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove();calcPOTotal()"><i class="fa-solid fa-trash"></i></button></td>`;
  tbl.querySelector('tbody').appendChild(tr);
  poRowIdx++;
}
function updatePOCost(sel) {
  const cost = sel.options[sel.selectedIndex]?.dataset.cost || 0;
  const row = sel.closest('tr');
  row.querySelector('.po-cost').value = parseFloat(cost).toFixed(2);
  calcPORow(row.querySelector('.po-qty'));
}
function calcPORow(inp) {
  const row  = inp.closest('tr');
  const qty  = parseFloat(row.querySelector('.po-qty').value) || 0;
  const cost = parseFloat(row.querySelector('.po-cost').value) || 0;
  row.querySelector('.po-sub').textContent = money(qty * cost);
  calcPOTotal();
}
function calcPOTotal() {
  let total = 0;
  document.querySelectorAll('#poItemsTable tbody tr').forEach(row => {
    const qty  = parseFloat(row.querySelector('.po-qty')?.value || 0);
    const cost = parseFloat(row.querySelector('.po-cost')?.value || 0);
    total += qty * cost;
  });
  const el = document.getElementById('poTotal');
  if (el) el.textContent = money(total);
}
