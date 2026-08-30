'use strict';

/* ── TOAST ──────────────────────────────────────────────────── */
function showToast(msg, type='success') {
  const box = document.getElementById('toast-container');
  if (!box) return;
  const t = document.createElement('div');
  t.className = 'toast ' + type;
  t.innerHTML = (type==='success'?'✓':'✗') + ' ' + msg;
  box.appendChild(t);
  setTimeout(() => { t.style.opacity='0'; t.style.transform='translateX(80px)'; t.style.transition='.28s ease'; setTimeout(()=>t.remove(),300); }, 3400);
}

/* ── SIDEBAR (mobile overlay only) ─────────────────────────── */
(function() {
  const sidebar = document.getElementById('sidebar');
  const toggle  = document.getElementById('sidebarToggle');
  if (!sidebar || !toggle) return;

  let overlay = document.getElementById('adminOverlay');
  if (!overlay) {
    overlay = document.createElement('div');
    overlay.id = 'adminOverlay';
    overlay.className = 'admin-sidebar-overlay';
    document.body.appendChild(overlay);
  }

  function isMobile() { return window.innerWidth <= 768; }

  function openSidebar() {
    sidebar.classList.add('open');
    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    sidebar.classList.remove('open');
    overlay.classList.remove('show');
    document.body.style.overflow = '';
  }

  toggle.addEventListener('click', e => {
    e.stopPropagation();
    if (isMobile()) {
      sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
    }
    // На десктопі toggle нічого не робить — sidebar завжди видимий
  });

  overlay.addEventListener('click', closeSidebar);
  document.addEventListener('keydown', e => { if (e.key==='Escape' && isMobile()) closeSidebar(); });
  sidebar.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', () => { if (isMobile()) closeSidebar(); });
  });
  window.addEventListener('resize', () => { if (!isMobile()) closeSidebar(); });
})();

/* ── MODAL ESCAPE ───────────────────────────────────────────── */
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') document.querySelectorAll('.modal.show').forEach(m => m.classList.remove('show'));
});

/* ── STATUS SELECT COLOR ────────────────────────────────────── */
document.querySelectorAll('.status-select').forEach(sel => {
  sel.addEventListener('change', function() { this.className = 'status-select status-' + this.value; });
});

console.log('%c📚 КнигаКрай Admin', 'color:#e8b84d;font-size:13px;font-weight:bold');
