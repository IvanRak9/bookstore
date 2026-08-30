<?php $pageTitle = 'Відгуки'; ?>
<div class="admin-page-header">
  <h1>⭐ Відгуки читачів</h1>
  <?php if ($pending > 0): ?>
  <span class="badge-pending">⏳ <?= $pending ?> очікують схвалення</span>
  <?php endif; ?>
</div>
<div class="table-wrap">
  <table class="admin-table">
    <thead><tr><th>Книга</th><th>Автор</th><th>Оцінка</th><th>Коментар</th><th>Статус</th><th>Дата</th><th>Дії</th></tr></thead>
    <tbody>
      <?php foreach ($reviews as $r): ?>
      <tr id="rev-row-<?= $r['id'] ?>">
        <td><?= htmlspecialchars($r['book_title']) ?></td>
        <td><?= htmlspecialchars($r['author_name']) ?></td>
        <td><?= str_repeat('★', $r['rating']) . str_repeat('☆', 5-$r['rating']) ?></td>
        <td style="max-width:280px"><?= htmlspecialchars(mb_substr($r['comment'],0,100)) ?><?= mb_strlen($r['comment'])>100?'…':'' ?></td>
        <td><span class="badge badge-<?= $r['is_approved'] ? 'active' : 'inactive' ?>"><?= $r['is_approved'] ? 'Схвалено' : 'Очікує' ?></span></td>
        <td><?= date('d.m.Y', strtotime($r['created_at'])) ?></td>
        <td class="actions">
          <?php if (!$r['is_approved']): ?>
          <button class="btn-icon" onclick="approveReview(<?= $r['id'] ?>)" title="Схвалити">✓</button>
          <?php endif; ?>
          <button class="btn-icon btn-danger" onclick="deleteReview(<?= $r['id'] ?>)" title="Видалити">🗑️</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script>
const REV_URL = '<?= SITE_URL ?>/admin/reviews';
function approveReview(id) {
  const fd = new FormData(); fd.append('action','approve'); fd.append('id',id);
  fetch(REV_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd})
    .then(r=>r.json()).then(d=>{ if(d.success){showToast(d.message,'success');setTimeout(()=>location.reload(),800);}else showToast(d.message,'error'); });
}
function deleteReview(id) {
  if(!confirm('Видалити відгук?')) return;
  const fd = new FormData(); fd.append('action','delete'); fd.append('id',id);
  fetch(REV_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd})
    .then(r=>r.json()).then(d=>{ if(d.success){document.getElementById('rev-row-'+id)?.remove();showToast(d.message,'success');}else showToast(d.message,'error'); });
}
</script>
