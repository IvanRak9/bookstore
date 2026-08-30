<?php $pageTitle = 'Автори'; ?>
<div class="admin-page-header">
  <h1>✍️ Автори</h1>
  <button class="btn btn-primary" onclick="openModal()">+ Додати</button>
</div>
<div class="table-wrap">
  <table class="admin-table">
    <thead><tr><th>ID</th><th>Ім'я</th><th>Країна</th><th>Рік нар.</th><th>Статус</th><th>Дії</th></tr></thead>
    <tbody>
      <?php foreach ($authors as $a): ?>
      <tr id="aut-row-<?= $a['id'] ?>">
        <td><?= $a['id'] ?></td>
        <td><strong><?= htmlspecialchars($a['name']) ?></strong></td>
        <td><?= htmlspecialchars($a['country'] ?? '—') ?></td>
        <td><?= $a['birth_year'] ?? '—' ?></td>
        <td><span class="badge badge-<?= $a['is_active'] ? 'active' : 'inactive' ?>"><?= $a['is_active'] ? 'Активний' : 'Прихований' ?></span></td>
        <td class="actions">
          <button class="btn-icon" onclick="editAuthor(<?= $a['id'] ?>, '<?= htmlspecialchars(addslashes($a['name'])) ?>', '<?= htmlspecialchars(addslashes($a['bio'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($a['country'] ?? '')) ?>', '<?= $a['birth_year'] ?? '' ?>')">✏️</button>
          <button class="btn-icon btn-danger" onclick="deleteAuthor(<?= $a['id'] ?>, '<?= htmlspecialchars(addslashes($a['name'])) ?>')">🗑️</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="modal" id="authorModal">
  <div class="modal-overlay" onclick="closeModal()"></div>
  <div class="modal-box modal-sm">
    <div class="modal-header"><h3 id="mTitle">Новий автор</h3><button class="modal-close" onclick="closeModal()">✕</button></div>
    <form id="authorForm" class="modal-body">
      <input type="hidden" id="aId" name="id"><input type="hidden" name="action" id="aAction" value="create">
      <div class="form-group"><label>Ім'я *</label><input type="text" name="name" id="aName" class="form-input" required></div>
      <div class="form-row">
        <div class="form-group"><label>Країна</label><input type="text" name="country" id="aCountry" class="form-input"></div>
        <div class="form-group"><label>Рік народження</label><input type="number" name="birth_year" id="aBirth" class="form-input" min="1400" max="2010"></div>
      </div>
      <div class="form-group"><label>Біографія</label><textarea name="bio" id="aBio" class="form-input" rows="4"></textarea></div>
    </form>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal()">Скасувати</button>
      <button class="btn btn-primary" onclick="submitAuthor()">Зберегти</button>
    </div>
  </div>
</div>
<script>
const AUT_URL='<?= SITE_URL ?>/admin/authors';
function openModal(){ document.getElementById('authorForm').reset(); document.getElementById('aId').value=''; document.getElementById('aAction').value='create'; document.getElementById('mTitle').textContent='Новий автор'; document.getElementById('authorModal').classList.add('show'); }
function closeModal(){ document.getElementById('authorModal').classList.remove('show'); }
function editAuthor(id,name,bio,country,birth){ document.getElementById('aId').value=id; document.getElementById('aAction').value='update'; document.getElementById('aName').value=name; document.getElementById('aBio').value=bio; document.getElementById('aCountry').value=country; document.getElementById('aBirth').value=birth; document.getElementById('mTitle').textContent='Редагування'; document.getElementById('authorModal').classList.add('show'); }
function submitAuthor(){ const fd=new FormData(document.getElementById('authorForm')); fetch(AUT_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){showToast(d.message,'success');closeModal();setTimeout(()=>location.reload(),800);}else showToast(d.message,'error'); }); }
function deleteAuthor(id,name){ if(!confirm('Видалити "'+name+'"?'))return; const fd=new FormData(); fd.append('action','delete'); fd.append('id',id); fetch(AUT_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){document.getElementById('aut-row-'+id)?.remove();showToast(d.message,'success');}else showToast(d.message,'error'); }); }
</script>
