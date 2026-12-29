'use strict';

/* ── BURGER MENU ────────────────────────────────────────────── */
(function() {
  const burger  = document.getElementById('burgerBtn');
  const nav     = document.getElementById('mainNav');
  const closeBtn= document.getElementById('mobileNavClose');
  const overlay = document.getElementById('mobileOverlay');
  if (!burger || !nav) return;

  function open() {
    nav.classList.add('open');
    burger.classList.add('open');
    overlay && overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
  }
  function close() {
    nav.classList.remove('open');
    burger.classList.remove('open');
    overlay && overlay.classList.remove('show');
    document.body.style.overflow = '';
  }

  burger.addEventListener('click', () => nav.classList.contains('open') ? close() : open());
  closeBtn  && closeBtn.addEventListener('click', close);
  overlay   && overlay.addEventListener('click', close);
  document.addEventListener('keydown', e => e.key === 'Escape' && close());
  window.addEventListener('resize', () => { if (window.innerWidth > 860) close(); });
  nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { if (window.innerWidth <= 860) close(); }));
})();

/* ── USER DROPDOWN ──────────────────────────────────────────── */
(function() {
  const btn  = document.getElementById('userMenuBtn');
  const wrap = btn?.closest('.user-menu-wrap');
  if (!btn || !wrap) return;
  btn.addEventListener('click', e => { e.stopPropagation(); wrap.classList.toggle('open'); });
  document.addEventListener('click', () => wrap.classList.remove('open'));
  document.addEventListener('keydown', e => e.key === 'Escape' && wrap.classList.remove('open'));
})();

/* ── LIVE SEARCH ────────────────────────────────────────────── */
(function() {
  const input    = document.getElementById('live-search');
  const dropdown = document.getElementById('search-results');
  if (!input || !dropdown) return;
  const siteUrl  = document.querySelector('meta[name="site-url"]')?.content || '';
  let timer;

  input.addEventListener('input', function() {
    clearTimeout(timer);
    const q = this.value.trim();
    if (q.length < 2) { dropdown.innerHTML = ''; dropdown.classList.remove('open'); return; }
    timer = setTimeout(() => search(q), 320);
  });

  async function search(q) {
    try {
      const res  = await fetch(siteUrl + '/api/search?q=' + encodeURIComponent(q), { headers: {'X-Requested-With':'XMLHttpRequest'} });
      const data = await res.json();
      render(data.results || []);
    } catch(e) { console.warn('Search:', e); }
  }

  function render(list) {
    if (!list.length) {
      dropdown.innerHTML = '<div class="search-result-item"><span class="sri-title">Нічого не знайдено</span></div>';
    } else {
      dropdown.innerHTML = list.map(r =>
        `<a href="${r.url}" class="search-result-item">
          <div><span class="sri-title">${esc(r.title)}</span>
          <span class="sri-meta">${esc(r.author)} · ${r.price} грн</span></div>
        </a>`
      ).join('');
    }
    dropdown.classList.add('open');
  }

  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !dropdown.contains(e.target)) dropdown.classList.remove('open');
  });
  input.addEventListener('keydown', e => { if (e.key === 'Escape') { dropdown.classList.remove('open'); input.blur(); } });

  function esc(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
})();

/* ── CART ───────────────────────────────────────────────────── */
function getCart() { try { return JSON.parse(localStorage.getItem('bk_cart') || '[]'); } catch { return []; } }
function saveCart(c) { localStorage.setItem('bk_cart', JSON.stringify(c)); }

// Оновлює ціни в кошику, якщо вони змінилися в магазині
async function refreshCartPrices(siteUrl) {
  const ids = getCart().map(i => i.id);
  if (!ids.length) return;
  try {
    const res = await fetch(siteUrl + '/api/cart?ids=' + ids.join(','));
    const { books } = await res.json();
    const prices = new Map(books.map(b => [Number(b.id), parseFloat(b.price)]));
    saveCart(getCart().map(i => prices.has(Number(i.id)) ? { ...i, price: prices.get(Number(i.id)) } : i));
  } catch { /* немає зв'язку: лишаємо збережені ціни, суму все одно рахує сервер */ }
}

function addToCart(id, title, price) {
  const cart = getCart();
  const item = cart.find(i => i.id === id);
  if (item) item.qty += 1;
  else cart.push({ id, title, price: parseFloat(price), qty: 1 });
  saveCart(cart);
  updateCartBadge();
  showCartToast(title);
}

function updateCartBadge() {
  const badge = document.getElementById('cartBadge');
  if (!badge) return;
  const n = getCart().reduce((s, i) => s + i.qty, 0);
  badge.textContent = n;
  badge.style.display = n > 0 ? 'inline-block' : 'none';
  if (n > 0) { badge.classList.add('bump'); setTimeout(() => badge.classList.remove('bump'), 300); }
}

function showCartToast(title) {
  const t = document.createElement('div');
  t.className = 'cart-toast';
  t.innerHTML = '🛒 «' + title.substring(0,28) + '» додано';
  document.body.appendChild(t);
  requestAnimationFrame(() => t.classList.add('show'));
  setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 350); }, 2400);
}


/* ── STAR RATING (сторінка книги, форма відгуку) ──────────────── */
document.querySelectorAll('.star-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const val = +this.dataset.value;
    const ratingInput = document.getElementById('ratingVal');
    if (ratingInput) ratingInput.value = val;
    document.querySelectorAll('.star-btn').forEach((s, i) => s.classList.toggle('active', i < val));
  });
  btn.addEventListener('mouseenter', function() {
    const val = +this.dataset.value;
    document.querySelectorAll('.star-btn').forEach((s, i) => s.classList.toggle('hover', i < val));
  });
});
document.getElementById('starInput')?.addEventListener('mouseleave', () => {
  document.querySelectorAll('.star-btn').forEach(s => s.classList.remove('hover'));
});

/* ── SCROLL REVEAL ──────────────────────────────────────────── */
if ('IntersectionObserver' in window) {
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.style.opacity='1'; e.target.style.transform='translateY(0)'; obs.unobserve(e.target); } });
  }, { threshold: 0.06, rootMargin: '0px 0px -16px 0px' });
  document.querySelectorAll('.book-card,.news-card,.category-card,.gallery-item-new').forEach(el => {
    el.style.opacity='0'; el.style.transform='translateY(16px)'; el.style.transition='opacity .38s ease,transform .38s ease';
    obs.observe(el);
  });
}

/* ── INIT ───────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', updateCartBadge);
