<?php $pageTitle = 'Замовлення'; ?>
<div class="admin-page-header"><h1>🛒 Замовлення</h1></div>
<div class="order-stats-row">
  <div class="mini-stat new">🆕 Нових: <strong><?= $stats['new']['cnt'] ?></strong></div>
  <div class="mini-stat processing">⚙️ В обробці: <strong><?= $stats['processing']['cnt'] ?></strong></div>
  <div class="mini-stat today">📅 Сьогодні: <strong><?= $stats['today']['cnt'] ?></strong></div>
  <div class="mini-stat total">💼 Усього: <strong><?= $stats['total']['cnt'] ?></strong> / <?= number_format($stats['total']['sum'], 0, '.', ' ') ?> грн</div>
</div>
<div class="table-wrap">
  <table class="admin-table">
    <thead><tr><th>№</th><th>Покупець</th><th>Email</th><th>Телефон</th><th>Сума</th><th>Статус</th><th>Дата</th><th>Дії</th></tr></thead>
    <tbody>
      <?php
        $statusLabels = ['new'=>'Нове','processing'=>'В обробці','shipped'=>'Відправлено','delivered'=>'Доставлено','cancelled'=>'Скасовано'];
      ?>
      <?php foreach ($orders as $o): ?>
      <tr id="ord-row-<?= $o['id'] ?>">
        <td><a href="#" onclick="viewOrder(<?= $o['id'] ?>); return false"><?= htmlspecialchars($o['order_number']) ?></a></td>
        <td><?= htmlspecialchars($o['customer_name']) ?></td>
        <td><?= htmlspecialchars($o['customer_email']) ?></td>
        <td><?= htmlspecialchars($o['customer_phone'] ?? '—') ?></td>
        <td><?= number_format($o['total_amount'], 2) ?> грн</td>
        <td>
          <select class="status-select status-<?= $o['status'] ?>" onchange="updateStatus(<?= $o['id'] ?>, this.value)">
            <?php foreach ($statusLabels as $val=>$label): ?>
            <option value="<?= $val ?>" <?= $o['status']===$val ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </td>
        <td><?= date('d.m.Y H:i', strtotime($o['created_at'])) ?></td>
        <td class="actions">
          <button class="btn-icon btn-danger" onclick="deleteOrder(<?= $o['id'] ?>)">🗑️</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script>
const ORD_URL='<?= SITE_URL ?>/admin/orders';
function updateStatus(id, status){ const fd=new FormData(); fd.append('action','update_status'); fd.append('id',id); fd.append('status',status); fetch(ORD_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success) showToast(d.message,'success'); else showToast(d.message,'error'); }); }
function deleteOrder(id){ if(!confirm('Видалити замовлення?'))return; const fd=new FormData(); fd.append('action','delete'); fd.append('id',id); fetch(ORD_URL,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd}).then(r=>r.json()).then(d=>{ if(d.success){document.getElementById('ord-row-'+id)?.remove();showToast(d.message,'success');}else showToast(d.message,'error'); }); }
function viewOrder(id){
  const fd = new FormData();
  fd.append('action', 'get');
  fd.append('id', id);
  fetch(ORD_URL, {method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body: fd})
    .then(r=>r.json())
    .then(d=>{
      if(!d.success) return showToast(d.message || 'Не вдалося завантажити замовлення', 'error');
      const o = d.data;
      const items = (o.items || []).map(i => `  • ${i.title} × ${i.quantity} — ${i.price} грн`).join('\n');
      alert('Замовлення '+o.order_number+'\n'+o.customer_name+'\n'+o.customer_email+'\nСума: '+o.total_amount+' грн\n\nТовари:\n'+(items || '—'));
    })
    .catch(() => showToast('Помилка завантаження замовлення', 'error'));
}
</script>
