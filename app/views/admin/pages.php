<?php $pageTitle = 'Сторінки сайту'; ?>
<div class="admin-page-header">
  <h1>📄 Сторінки</h1>
  <button class="btn btn-primary" onclick="openPageModal()">+ Додати сторінку</button>
</div>
<div class="table-wrap">
  <table class="admin-table">
    <thead><tr><th>ID</th><th>Заголовок</th><th>Slug</th><th>Статус</th><th>Дата</th><th>Дії</th></tr></thead>
    <tbody>
      <?php foreach ($pages as $p): ?>
      <tr id="pg-row-<?= $p['id'] ?>">
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['title']) ?></td>
        <td><a href="<?= SITE_URL ?>/page/<?= $p['slug'] ?>" target="_blank"><code><?= htmlspecialchars($p['slug']) ?></code></a></td>
        <td><span class="badge badge-<?= $p['is_active'] ? 'active' : 'inactive' ?>"><?= $p['is_active'] ? 'Активна' : 'Прихована' ?></span></td>
        <td><?= date('d.m.Y', strtotime($p['created_at'])) ?></td>
        <td class="actions">
          <button class="btn-icon" onclick="editPage(<?= $p['id'] ?>, <?= htmlspecialchars(json_encode($p)) ?>)">✏️</button>
          <button class="btn-icon btn-danger" onclick="deletePage(<?= $p['id'] ?>)">🗑️</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="modal" id="pageModal">
  <div class="modal-overlay" onclick="closePageModal()"></div>
  <div class="modal-box modal-lg">
    <div class="modal-header"><h3 id="pageModalTitle">Нова сторінка</h3><button class="modal-close" onclick="closePageModal()">✕</button></div>
    <form id="pageForm" class="modal-body">
      <input type="hidden" id="pgId" name="id">
      <input type="hidden" name="action" id="pgAction" value="create">
      <div class="form-group"><label>Заголовок *</label><input type="text" name="title" id="pgTitle" class="form-input" required></div>
      <div class="form-group"><label>Вміст (HTML дозволено)</label><textarea name="content" id="pgContent" class="form-input" rows="12"></textarea></div>
    </form>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closePageModal()">Скасувати</button>
      <button class="btn btn-primary" onclick="submitPage()">Зберегти</button>
    </div>
  </div>
</div>
<script>
const PG_URL='<?= SITE_URL ?>/admin/pages';
function openPageModal(){ document.getElementById('pageForm').reset(); document.getElementById('pgId').value=''; document.getElementById('pgAction').value='create'; document.getElementById('pageModalTitle').textContent='Нова сторінка'; document.getElementById('pageModal').classList.add('show'); }
function closePageModal(){ document.getElementById('pageModal').classList.remove('show'); }
function editPage(id, data){ document.getElementById('pgId').value=id; document.getElementById('pgAction').value='update'; document.getElementById('pgTitle').value=data.title; document.getElementById('pgContent').value=data.content; document.getElementById('pageModalTitle').textContent='Редагування'; document.getElementById('pageModal').classList.add('show'); }
function submitPage(){ const fd=new FormData(document.getElementById('pageForm')); fetch(PG_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){showToast(d.message,'success');closePageModal();setTimeout(()=>location.reload(),800);}else showToast(d.message,'error'); }); }
function deletePage(id){ if(!confirm('Видалити сторінку?'))return; const fd=new FormData(); fd.append('action','delete'); fd.append('id',id); fetch(PG_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){document.getElementById('pg-row-'+id)?.remove();showToast(d.message,'success');}else showToast(d.message,'error'); }); }
</script>
