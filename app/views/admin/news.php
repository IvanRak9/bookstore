<?php $pageTitle = 'Новини'; ?>
<div class="admin-page-header">
  <h1>📰 Новини</h1>
  <button class="btn btn-primary" onclick="openNewsModal()">+ Додати</button>
</div>
<div class="table-wrap">
  <table class="admin-table">
    <thead><tr><th>ID</th><th>Заголовок</th><th>Автор</th><th>Перегляди</th><th>Статус</th><th>Дата</th><th>Дії</th></tr></thead>
    <tbody>
      <?php foreach ($news as $n): ?>
      <tr id="news-row-<?= $n['id'] ?>">
        <td><?= $n['id'] ?></td>
        <td><?= htmlspecialchars($n['title']) ?></td>
        <td><?= htmlspecialchars($n['admin_name']) ?></td>
        <td><?= $n['views_count'] ?></td>
        <td><span class="badge badge-<?= $n['is_published'] ? 'active' : 'inactive' ?>"><?= $n['is_published'] ? 'Опублікована' : 'Чернетка' ?></span></td>
        <td><?= $n['published_at'] ? date('d.m.Y', strtotime($n['published_at'])) : '—' ?></td>
        <td class="actions">
          <button class="btn-icon" onclick="editNews(<?= $n['id'] ?>, <?= htmlspecialchars(json_encode($n)) ?>)">✏️</button>
          <button class="btn-icon btn-danger" onclick="deleteNews(<?= $n['id'] ?>)">🗑️</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="modal" id="newsModal">
  <div class="modal-overlay" onclick="closeNewsModal()"></div>
  <div class="modal-box modal-lg">
    <div class="modal-header"><h3 id="newsModalTitle">Нова новина</h3><button class="modal-close" onclick="closeNewsModal()">✕</button></div>
    <form id="newsForm" class="modal-body">
      <input type="hidden" id="newsId" name="id">
      <input type="hidden" name="action" id="newsAction" value="create">
      <div class="form-group"><label>Заголовок *</label><input type="text" name="title" id="newsTitle" class="form-input" required></div>
      <div class="form-group"><label>Анонс</label><textarea name="excerpt" id="newsExcerpt" class="form-input" rows="2"></textarea></div>
      <div class="form-group"><label>Повний текст *</label><textarea name="content" id="newsContent" class="form-input" rows="8" required></textarea></div>
      <label class="checkbox-label"><input type="checkbox" name="is_published" id="newsPublished"> Опублікувати</label>
    </form>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeNewsModal()">Скасувати</button>
      <button class="btn btn-primary" onclick="submitNews()">Зберегти</button>
    </div>
  </div>
</div>
<script>
const NEWS_URL='<?= SITE_URL ?>/admin/news';
function openNewsModal(){ document.getElementById('newsForm').reset(); document.getElementById('newsId').value=''; document.getElementById('newsAction').value='create'; document.getElementById('newsModalTitle').textContent='Нова новина'; document.getElementById('newsModal').classList.add('show'); }
function closeNewsModal(){ document.getElementById('newsModal').classList.remove('show'); }
function editNews(id, data){ document.getElementById('newsId').value=id; document.getElementById('newsAction').value='update'; document.getElementById('newsTitle').value=data.title; document.getElementById('newsExcerpt').value=data.excerpt||''; document.getElementById('newsContent').value=data.content; document.getElementById('newsPublished').checked=data.is_published==1; document.getElementById('newsModalTitle').textContent='Редагування'; document.getElementById('newsModal').classList.add('show'); }
function submitNews(){ const fd=new FormData(document.getElementById('newsForm')); if(document.getElementById('newsPublished').checked) fd.set('is_published',1); fetch(NEWS_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){showToast(d.message,'success');closeNewsModal();setTimeout(()=>location.reload(),800);}else showToast(d.message,'error'); }); }
function deleteNews(id){ if(!confirm('Видалити новину?'))return; const fd=new FormData(); fd.append('action','delete'); fd.append('id',id); fetch(NEWS_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){document.getElementById('news-row-'+id)?.remove();showToast(d.message,'success');}else showToast(d.message,'error'); }); }
</script>
