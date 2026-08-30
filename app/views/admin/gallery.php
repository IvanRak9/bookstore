<?php $pageTitle = 'Фотогалерея'; ?>
<div class="admin-page-header">
  <h1>🖼️ Фотогалерея</h1>
  <button class="btn btn-primary" onclick="openGModal()">+ Додати фото</button>
</div>
<div class="gallery-admin-grid">
  <?php foreach ($photos as $p): ?>
  <div class="gallery-admin-item" id="gal-row-<?= $p['id'] ?>">
    <div class="gal-preview" style="background:<?= sprintf('hsl(%d,45%%,75%%)', abs(crc32($p['title'])) % 360) ?>">
      <span>🖼️</span>
    </div>
    <div class="gal-info">
      <strong><?= htmlspecialchars($p['title']) ?></strong>
      <small><?= htmlspecialchars($p['album']) ?></small>
      <?php if ($p['description']): ?><p><?= htmlspecialchars($p['description']) ?></p><?php endif; ?>
    </div>
    <div class="gal-actions">
      <button class="btn-icon" onclick="editGal(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['title'])) ?>', '<?= htmlspecialchars(addslashes($p['description'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($p['album'])) ?>')">✏️</button>
      <button class="btn-icon btn-danger" onclick="deleteGal(<?= $p['id'] ?>)">🗑️</button>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<div class="modal" id="galModal">
  <div class="modal-overlay" onclick="closeGModal()"></div>
  <div class="modal-box modal-sm">
    <div class="modal-header"><h3 id="gTitle">Нове фото</h3><button class="modal-close" onclick="closeGModal()">✕</button></div>
    <form id="galForm" class="modal-body">
      <input type="hidden" id="gId" name="id"><input type="hidden" name="action" id="gAction" value="create">
      <div class="form-group"><label>Назва *</label><input type="text" name="title" id="gName" class="form-input" required></div>
      <div class="form-group"><label>Шлях до зображення *</label><input type="text" name="image_path" id="gPath" class="form-input" placeholder="/images/gallery/photo.jpg"></div>
      <div class="form-group"><label>Альбом</label><input type="text" name="album" id="gAlbum" class="form-input" value="Загальне"></div>
      <div class="form-group"><label>Опис</label><textarea name="description" id="gDesc" class="form-input" rows="3"></textarea></div>
    </form>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeGModal()">Скасувати</button>
      <button class="btn btn-primary" onclick="submitGal()">Зберегти</button>
    </div>
  </div>
</div>
<script>
const GAL_URL='<?= SITE_URL ?>/admin/gallery';
function openGModal(){ document.getElementById('galForm').reset(); document.getElementById('gId').value=''; document.getElementById('gAction').value='create'; document.getElementById('gTitle').textContent='Нове фото'; document.getElementById('galModal').classList.add('show'); }
function closeGModal(){ document.getElementById('galModal').classList.remove('show'); }
function editGal(id,title,desc,album){ document.getElementById('gId').value=id; document.getElementById('gAction').value='update'; document.getElementById('gName').value=title; document.getElementById('gDesc').value=desc; document.getElementById('gAlbum').value=album; document.getElementById('gTitle').textContent='Редагування'; document.getElementById('galModal').classList.add('show'); }
function submitGal(){ const fd=new FormData(document.getElementById('galForm')); fetch(GAL_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){showToast(d.message,'success');closeGModal();setTimeout(()=>location.reload(),800);}else showToast(d.message,'error'); }); }
function deleteGal(id){ if(!confirm('Видалити фото?'))return; const fd=new FormData(); fd.append('action','delete'); fd.append('id',id); fetch(GAL_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){document.getElementById('gal-row-'+id)?.remove();showToast(d.message,'success');}else showToast(d.message,'error'); }); }
</script>
