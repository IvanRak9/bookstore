<?php $pageTitle = 'Категорії'; ?>
<div class="admin-page-header">
  <h1>🗂️ Категорії</h1>
  <button class="btn btn-primary" onclick="openCatModal()">+ Додати</button>
</div>
<div class="table-wrap">
  <table class="admin-table">
    <thead><tr><th>ID</th><th>Назва</th><th>Slug</th><th>Опис</th><th>Статус</th><th>Дії</th></tr></thead>
    <tbody>
      <?php foreach ($categories as $c): ?>
      <tr id="cat-row-<?= $c['id'] ?>">
        <td><?= $c['id'] ?></td>
        <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
        <td><code><?= htmlspecialchars($c['slug']) ?></code></td>
        <td><?= htmlspecialchars($c['description'] ?? '') ?></td>
        <td><span class="badge badge-<?= $c['is_active'] ? 'active' : 'inactive' ?>"><?= $c['is_active'] ? 'Активна' : 'Прихована' ?></span></td>
        <td class="actions">
          <button class="btn-icon" onclick="editCat(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($c['name'])) ?>', '<?= htmlspecialchars(addslashes($c['description'] ?? '')) ?>')">✏️</button>
          <button class="btn-icon btn-danger" onclick="deleteCat(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($c['name'])) ?>')">🗑️</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="modal" id="catModal">
  <div class="modal-overlay" onclick="closeCatModal()"></div>
  <div class="modal-box modal-sm">
    <div class="modal-header"><h3 id="catModalTitle">Нова категорія</h3><button class="modal-close" onclick="closeCatModal()">✕</button></div>
    <form id="catForm" class="modal-body">
      <input type="hidden" id="catId" name="id">
      <input type="hidden" name="action" id="catAction" value="create">
      <div class="form-group"><label>Назва *</label><input type="text" name="name" id="catName" class="form-input" required></div>
      <div class="form-group"><label>Опис</label><textarea name="description" id="catDesc" class="form-input" rows="3"></textarea></div>
    </form>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeCatModal()">Скасувати</button>
      <button class="btn btn-primary" onclick="submitCat()">Зберегти</button>
    </div>
  </div>
</div>
<script>
const CAT_URL = '<?= SITE_URL ?>/admin/categories';
function openCatModal(){ document.getElementById('catForm').reset(); document.getElementById('catId').value=''; document.getElementById('catAction').value='create'; document.getElementById('catModalTitle').textContent='Нова категорія'; document.getElementById('catModal').classList.add('show'); }
function closeCatModal(){ document.getElementById('catModal').classList.remove('show'); }
function editCat(id, name, desc){ document.getElementById('catId').value=id; document.getElementById('catAction').value='update'; document.getElementById('catName').value=name; document.getElementById('catDesc').value=desc; document.getElementById('catModalTitle').textContent='Редагування'; document.getElementById('catModal').classList.add('show'); }
function submitCat(){ const fd=new FormData(document.getElementById('catForm')); fetch(CAT_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){showToast(d.message,'success');closeCatModal();setTimeout(()=>location.reload(),800);}else showToast(d.message,'error'); }); }
function deleteCat(id,name){ if(!confirm('Видалити "'+name+'"?'))return; const fd=new FormData(); fd.append('action','delete'); fd.append('id',id); fetch(CAT_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){document.getElementById('cat-row-'+id)?.remove();showToast(d.message,'success');}else showToast(d.message,'error'); }); }
</script>
