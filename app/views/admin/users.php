<?php $pageTitle = 'Користувачі'; ?>
<div class="admin-page-header">
  <h1>👥 Користувачі сайту</h1>
  <div style="font-size:.82rem;color:var(--a-muted)">Всього: <?= count($users) ?></div>
</div>
<div class="table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th>ID</th><th>Логін</th><th>Email</th><th>Ім'я</th>
        <th>Роль</th><th>Статус</th><th>Реєстрація</th><th>Дії</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr id="usr-row-<?= $u['id'] ?>">
        <td><?= $u['id'] ?></td>
        <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['full_name'] ?? '—') ?></td>
        <td>
          <span class="role-badge role-<?= $u['role'] ?? 'user' ?>" id="role-badge-<?= $u['id'] ?>">
            <?= ($u['role'] ?? 'user') === 'admin' ? '👑 Адмін' : '👤 Юзер' ?>
          </span>
        </td>
        <td>
          <span class="badge badge-<?= $u['is_active'] ? 'active' : 'inactive' ?>">
            <?= $u['is_active'] ? 'Активний' : 'Заблоковано' ?>
          </span>
        </td>
        <td><?= date('d.m.Y', strtotime($u['created_at'])) ?></td>
        <td class="actions">
          <!-- Видати/забрати роль адміна -->
          <?php if (($u['role'] ?? 'user') === 'admin'): ?>
          <button class="btn-icon" title="Зняти роль адміна"
            onclick="setRole(<?= $u['id'] ?>, 'user', this)">⬇️</button>
          <?php else: ?>
          <button class="btn-icon" title="Видати роль адміна"
            onclick="setRole(<?= $u['id'] ?>, 'admin', this)">👑</button>
          <?php endif; ?>
          <!-- Блок/розблок -->
          <button class="btn-icon" onclick="toggleUser(<?= $u['id'] ?>)"
            title="<?= $u['is_active'] ? 'Заблокувати' : 'Розблокувати' ?>"
            id="toggle-btn-<?= $u['id'] ?>">
            <?= $u['is_active'] ? '🔒' : '🔓' ?>
          </button>
          <!-- Видалити -->
          <button class="btn-icon btn-danger"
            onclick="deleteUser(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['username'])) ?>')">
            🗑️
          </button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="role-legend">
  <div class="legend-info">
    <span class="role-badge role-admin">👑 Адмін</span>
    <span>— позначка ролі користувача. <strong>Не надає</strong> доступу до адмін-панелі: доступ до /admin мають лише облікові записи з таблиці «Адміністратори» (розділ входу /login)</span>
  </div>
  <div class="legend-info">
    <span class="role-badge role-user">👤 Юзер</span>
    <span>— звичайний покупець</span>
  </div>
</div>

<script>
const USR_URL = '<?= SITE_URL ?>/admin/users';

async function setRole(id, role, btn) {
  const label = role === 'admin' ? 'видати роль адміна' : 'зняти роль адміна';
  if (!confirm(`Ви впевнені що хочете ${label} для цього користувача?`)) return;

  btn.disabled = true;
  const fd = new FormData();
  fd.append('action', 'set_role');
  fd.append('id', id);
  fd.append('role', role);

  const res = await fetch(USR_URL, {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: fd
  });
  const d = await res.json();
  if (d.success) {
    showToast(d.message, 'success');
    setTimeout(() => location.reload(), 700);
  } else {
    showToast(d.message, 'error');
    btn.disabled = false;
  }
}

function toggleUser(id) {
  const fd = new FormData();
  fd.append('action', 'toggle');
  fd.append('id', id);
  fetch(USR_URL, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd })
    .then(r => r.json())
    .then(d => {
      if (d.success) { showToast(d.message, 'success'); setTimeout(() => location.reload(), 600); }
      else showToast(d.message, 'error');
    });
}

function deleteUser(id, name) {
  if (!confirm(`Видалити користувача "${name}"? Цю дію неможливо скасувати.`)) return;
  const fd = new FormData();
  fd.append('action', 'delete');
  fd.append('id', id);
  fetch(USR_URL, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd })
    .then(r => r.json())
    .then(d => {
      if (d.success) { document.getElementById('usr-row-' + id)?.remove(); showToast(d.message, 'success'); }
      else showToast(d.message, 'error');
    });
}
</script>
