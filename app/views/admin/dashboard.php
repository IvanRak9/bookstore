<?php
$pageTitle = 'Панель керування';
$statusLabels = ['new'=>'Нові','processing'=>'В обробці','shipped'=>'Відправлено','delivered'=>'Доставлено','cancelled'=>'Скасовано'];
$statusColors = ['new'=>'#3498db','processing'=>'#f39c12','shipped'=>'#9b59b6','delivered'=>'#27ae60','cancelled'=>'#e74c3c'];
?>

<div class="dashboard">

  <!-- ── KPI КАРТКИ ─────────────────────────────────────────── -->
  <div class="kpi-grid">
    <div class="kpi-card kpi-revenue">
      <div class="kpi-icon">💰</div>
      <div class="kpi-body">
        <div class="kpi-val"><?= number_format($stats['revenue'], 0, '.', ' ') ?> грн</div>
        <div class="kpi-label">Загальний дохід</div>
        <div class="kpi-sub">цього місяця: <?= number_format($stats['revenue_month'], 0, '.', ' ') ?> грн</div>
      </div>
    </div>
    <div class="kpi-card kpi-orders">
      <div class="kpi-icon">🛒</div>
      <div class="kpi-body">
        <div class="kpi-val"><?= $stats['orders'] ?></div>
        <div class="kpi-label">Замовлень</div>
        <div class="kpi-sub">нових: <span class="kpi-badge"><?= $stats['orders_new'] ?></span> · сьогодні: <?= $stats['orders_today'] ?></div>
      </div>
    </div>
    <div class="kpi-card kpi-books">
      <div class="kpi-icon">📖</div>
      <div class="kpi-body">
        <div class="kpi-val"><?= $stats['books'] ?></div>
        <div class="kpi-label">Книг у каталозі</div>
        <div class="kpi-sub"><?= $stats['categories'] ?> категорій · <?= $stats['authors'] ?> авторів</div>
      </div>
    </div>
    <div class="kpi-card kpi-users">
      <div class="kpi-icon">👥</div>
      <div class="kpi-body">
        <div class="kpi-val"><?= $stats['users'] ?></div>
        <div class="kpi-label">Користувачів</div>
        <div class="kpi-sub">активних: <?= $stats['users_active'] ?></div>
      </div>
    </div>
    <div class="kpi-card kpi-news">
      <div class="kpi-icon">📰</div>
      <div class="kpi-body">
        <div class="kpi-val"><?= $stats['news'] ?></div>
        <div class="kpi-label">Новин</div>
        <div class="kpi-sub">галерея: <?= $stats['gallery'] ?> фото</div>
      </div>
    </div>
    <div class="kpi-card kpi-reviews">
      <div class="kpi-icon">⭐</div>
      <div class="kpi-body">
        <div class="kpi-val"><?= $stats['reviews'] ?></div>
        <div class="kpi-label">Відгуків</div>
        <div class="kpi-sub">
          <?php if ($stats['reviews_pending'] > 0): ?>
          <a href="<?= SITE_URL ?>/admin/reviews" class="kpi-alert">⏳ <?= $stats['reviews_pending'] ?> на модерації</a>
          <?php else: ?>всі схвалено ✓<?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- ── ГРАФІКИ ────────────────────────────────────────────── -->
  <div class="charts-row">

    <!-- Графік доходів -->
    <div class="chart-card chart-lg">
      <div class="chart-header">
        <h3>📈 Дохід за останні 6 місяців</h3>
      </div>
      <div class="chart-body">
        <canvas id="revenueChart" height="200"></canvas>
      </div>
    </div>

    <!-- Статус замовлень -->
    <div class="chart-card chart-sm">
      <div class="chart-header">
        <h3>🥧 Статуси замовлень</h3>
      </div>
      <div class="chart-body chart-donut-wrap">
        <canvas id="statusChart" height="200"></canvas>
        <div class="donut-legend" id="donutLegend"></div>
      </div>
    </div>

  </div>

  <!-- ── НИЖНІЙ БЛОК ────────────────────────────────────────── -->
  <div class="dashboard-bottom">

    <!-- Топ книг -->
    <div class="dash-card">
      <div class="dash-card-header">
        <h3>🏆 Топ-5 книг за продажами</h3>
      </div>
      <div class="top-books-list">
        <?php foreach ($topBooks as $i => $b): ?>
        <div class="top-book-row">
          <div class="top-rank <?= $i===0?'rank-gold':($i===1?'rank-silver':($i===2?'rank-bronze':'')) ?>"><?= $i+1 ?></div>
          <div class="top-book-title"><?= htmlspecialchars($b['title']) ?></div>
          <div class="top-book-qty"><?= $b['qty'] ?> шт.</div>
          <div class="top-book-bar">
            <?php $maxQty = max(array_column($topBooks,'qty')) ?: 1; ?>
            <div class="bar-fill" style="width:<?= round($b['qty']/$maxQty*100) ?>%"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($topBooks)): ?><p class="dash-empty">Замовлень ще немає</p><?php endif; ?>
      </div>
    </div>

    <!-- Категорії -->
    <div class="dash-card">
      <div class="dash-card-header">
        <h3>🗂️ Книги по категоріях</h3>
      </div>
      <div class="cat-stats-list">
        <?php
        $catIcons = ['Романи'=>'📖','Детективи'=>'🔍','Фантастика'=>'🚀','Поезія'=>'🌸','Для дітей'=>'🎨'];
        $maxCat = max(array_column($catStats, 'book_count')) ?: 1;
        ?>
        <?php foreach ($catStats as $cat): ?>
        <div class="cat-stat-row">
          <div class="cat-icon"><?= $catIcons[$cat['name']] ?? '📚' ?></div>
          <div class="cat-name"><?= htmlspecialchars($cat['name']) ?></div>
          <div class="cat-count"><?= $cat['book_count'] ?></div>
          <div class="cat-bar">
            <div class="bar-fill bar-cat" style="width:<?= round($cat['book_count']/$maxCat*100) ?>%"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Активність -->
    <div class="dash-card">
      <div class="dash-card-header">
        <h3>🕐 Остання активність</h3>
      </div>
      <div class="activity-feed">
        <?php foreach ($activity as $act): ?>
        <div class="activity-item">
          <?php if ($act['type'] === 'order'): ?>
            <span class="act-icon act-order">🛒</span>
            <div class="act-body">
              <strong><?= htmlspecialchars($act['label']) ?></strong>
              <span class="act-val"><?= number_format($act['value'],2) ?> грн</span>
            </div>
          <?php elseif ($act['type'] === 'review'): ?>
            <span class="act-icon act-review">⭐</span>
            <div class="act-body">
              <strong><?= htmlspecialchars(mb_substr($act['label'],0,40)) ?>…</strong>
              <span class="act-val"><?= str_repeat('★',(int)$act['value']) ?></span>
            </div>
          <?php else: ?>
            <span class="act-icon act-user">👤</span>
            <div class="act-body">
              <strong>@<?= htmlspecialchars($act['label']) ?></strong>
              <span class="act-val">новий користувач</span>
            </div>
          <?php endif; ?>
          <time class="act-time"><?= date('d.m H:i', strtotime($act['created_at'])) ?></time>
        </div>
        <?php endforeach; ?>
        <?php if (empty($activity)): ?><p class="dash-empty">Активності немає</p><?php endif; ?>
      </div>
    </div>

  </div>

  <!-- ── ОСТАННІ ЗАМОВЛЕННЯ ─────────────────────────────────── -->
  <div class="dash-card dash-card-full">
    <div class="dash-card-header">
      <h3>🛒 Останні замовлення</h3>
      <a href="<?= SITE_URL ?>/admin/orders" class="dash-link">Всі замовлення →</a>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead><tr><th>Номер</th><th>Покупець</th><th>Email</th><th>Сума</th><th>Статус</th><th>Дата</th></tr></thead>
        <tbody>
          <?php foreach ($recentOrders as $o): ?>
          <tr>
            <td><code><?= htmlspecialchars($o['order_number']) ?></code></td>
            <td><?= htmlspecialchars($o['customer_name']) ?></td>
            <td><?= htmlspecialchars($o['customer_email']) ?></td>
            <td><strong><?= number_format($o['total_amount'],2) ?> грн</strong></td>
            <td><span class="badge badge-<?= $o['status'] ?>"><?= $statusLabels[$o['status']] ?? $o['status'] ?></span></td>
            <td><?= date('d.m.Y H:i', strtotime($o['created_at'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ── ШВИДКІ ДІЇ ────────────────────────────────────────── -->
  <div class="quick-actions">
    <h3>⚡ Швидкі дії</h3>
    <div class="actions-grid">
      <a href="<?= SITE_URL ?>/admin/books"      class="action-btn">📖 Додати книгу</a>
      <a href="<?= SITE_URL ?>/admin/news"        class="action-btn">📰 Написати новину</a>
      <a href="<?= SITE_URL ?>/admin/orders"      class="action-btn">🛒 Замовлення</a>
      <a href="<?= SITE_URL ?>/admin/reviews"     class="action-btn">⭐ Відгуки<?= $stats['reviews_pending']>0?' ('.$stats['reviews_pending'].')':'' ?></a>
      <a href="<?= SITE_URL ?>/admin/gallery"     class="action-btn">🖼️ Галерея</a>
      <a href="<?= SITE_URL ?>/admin/users"       class="action-btn">👥 Користувачі</a>
      <a href="<?= SITE_URL ?>/admin/categories"  class="action-btn">🗂️ Категорії</a>
      <a href="<?= SITE_URL ?>/admin/pages"       class="action-btn">📄 Сторінки</a>
    </div>
  </div>

</div>

<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const isDark = true;
Chart.defaults.color = '#888aa8';
Chart.defaults.borderColor = '#2a2a48';

// ── Графік доходів ────────────────────────────────────────────
const revenueData = <?= json_encode(array_values($revenueChart), JSON_UNESCAPED_UNICODE) ?>;
new Chart(document.getElementById('revenueChart'), {
  type: 'bar',
  data: {
    labels: revenueData.map(d => d.label),
    datasets: [
      {
        label: 'Дохід (грн)',
        data: revenueData.map(d => parseFloat(d.revenue)),
        backgroundColor: 'rgba(192,57,43,.75)',
        borderColor: '#c0392b',
        borderWidth: 2,
        borderRadius: 6,
        yAxisID: 'y',
      },
      {
        label: 'Замовлень',
        data: revenueData.map(d => parseInt(d.orders_count)),
        type: 'line',
        borderColor: '#e8b84d',
        backgroundColor: 'rgba(232,184,77,.15)',
        borderWidth: 2,
        pointRadius: 4,
        pointBackgroundColor: '#e8b84d',
        tension: 0.4,
        fill: true,
        yAxisID: 'y1',
      }
    ]
  },
  options: {
    responsive: true,
    interaction: { mode: 'index', intersect: false },
    plugins: { legend: { position: 'top' } },
    scales: {
      y:  { type:'linear', position:'left',  beginAtZero:true, ticks:{ callback: v => v.toLocaleString()+' ₴' } },
      y1: { type:'linear', position:'right', beginAtZero:true, grid:{ drawOnChartArea:false } }
    }
  }
});

// ── Пончик статусів ───────────────────────────────────────────
const statusData = <?= json_encode(array_values($statusChart), JSON_UNESCAPED_UNICODE) ?>;
const statusLabelsMap = {
  new:'Нові', processing:'В обробці', shipped:'Відправлено',
  delivered:'Доставлено', cancelled:'Скасовано'
};
const statusColorsMap = {
  new:'#3498db', processing:'#f39c12', shipped:'#9b59b6',
  delivered:'#27ae60', cancelled:'#e74c3c'
};
const donutChart = new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: statusData.map(d => statusLabelsMap[d.status] ?? d.status),
    datasets: [{
      data: statusData.map(d => parseInt(d.cnt)),
      backgroundColor: statusData.map(d => statusColorsMap[d.status] ?? '#888'),
      borderColor: '#1e1e35',
      borderWidth: 3,
      hoverOffset: 6,
    }]
  },
  options: {
    responsive: true,
    cutout: '68%',
    plugins: {
      legend: { display: false },
      tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed}` } }
    }
  }
});

// Кастомна легенда пончика
const legend = document.getElementById('donutLegend');
if (legend) {
  statusData.forEach((d, i) => {
    legend.innerHTML += `
      <div class="legend-item">
        <span class="legend-dot" style="background:${statusColorsMap[d.status]??'#888'}"></span>
        <span>${statusLabelsMap[d.status]??d.status}</span>
        <strong>${d.cnt}</strong>
      </div>`;
  });
}
</script>
