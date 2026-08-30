<?php
$pageTitle = 'Мій профіль';
$statusLabels = ['new'=>'Нове','processing'=>'В обробці','shipped'=>'Відправлено','delivered'=>'Доставлено','cancelled'=>'Скасовано'];
$statusColors = ['new'=>'blue','processing'=>'orange','shipped'=>'purple','delivered'=>'green','cancelled'=>'red'];
$avatarList = ['📚','🦁','🐺','🦊','🐻','🐼','🐨','🦝','🐸','🐧','🦋','🌻','🌺','⭐','🎭','🏆'];
?>
<div class="container profile-page py-4">

  <?php if ($welcome): ?>
  <div class="welcome-banner">
    🎉 Ласкаво просимо, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>! Ваш акаунт успішно створено.
  </div>
  <?php endif; ?>

  <!-- HERO -->
  <div class="profile-hero">
    <div class="profile-avatar-lg"><?= $user['avatar'] ?: '📚' ?></div>
    <div class="profile-hero-info">
      <h1><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></h1>
      <p class="profile-username">@<?= htmlspecialchars($user['username']) ?></p>
      <p class="profile-since">📅 На сайті з <?= date('F Y', strtotime($user['created_at'])) ?></p>
      <div class="profile-hero-actions">
        <a href="<?= SITE_URL ?>/profile/edit" class="btn btn-primary btn-sm">✏️ Редагувати профіль</a>
        <a href="<?= SITE_URL ?>/wishlist" class="btn btn-outline btn-sm">❤️ Обране (<?= $stats['wishCount'] ?>)</a>
        <a href="<?= SITE_URL ?>/logout" class="btn btn-ghost-dark btn-sm">🚪 Вийти</a>
      </div>
    </div>
  </div>

  <!-- STATS -->
  <div class="profile-stats">
    <div class="pstat-card">
      <div class="pstat-icon">🛒</div>
      <div class="pstat-val"><?= $stats['orderCount'] ?></div>
      <div class="pstat-label">Замовлень</div>
    </div>
    <div class="pstat-card">
      <div class="pstat-icon">💰</div>
      <div class="pstat-val"><?= number_format($stats['totalSpent'], 0, '.', ' ') ?></div>
      <div class="pstat-label">Витрачено (грн)</div>
    </div>
    <div class="pstat-card">
      <div class="pstat-icon">❤️</div>
      <div class="pstat-val"><?= $stats['wishCount'] ?></div>
      <div class="pstat-label">В обраному</div>
    </div>
    <div class="pstat-card">
      <div class="pstat-icon">⭐</div>
      <div class="pstat-val"><?= $stats['reviewCount'] ?></div>
      <div class="pstat-label">Відгуків</div>
    </div>
  </div>

  <div class="profile-grid">

    <!-- ЗАМОВЛЕННЯ -->
    <section class="profile-section">
      <div class="section-head">
        <h2>🛒 Мої замовлення</h2>
        <?php if ($stats['orderCount'] > 5): ?>
        <span class="section-count"><?= $stats['orderCount'] ?> всього</span>
        <?php endif; ?>
      </div>
      <?php if (empty($recentOrders)): ?>
        <div class="profile-empty">
          <span>🛒</span><p>Замовлень ще немає</p>
          <a href="<?= SITE_URL ?>/catalog" class="btn btn-primary btn-sm">До каталогу</a>
        </div>
      <?php else: ?>
        <div class="orders-list">
          <?php foreach ($recentOrders as $order): ?>
          <div class="order-row">
            <div class="order-num"><?= htmlspecialchars($order['order_number']) ?></div>
            <div class="order-date"><?= date('d.m.Y', strtotime($order['created_at'])) ?></div>
            <div class="order-amount"><?= number_format($order['total_amount'], 2) ?> грн</div>
            <div class="order-status">
              <span class="status-pill status-<?= $statusColors[$order['status']] ?? 'blue' ?>">
                <?= $statusLabels[$order['status']] ?? $order['status'] ?>
              </span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- ОБРАНЕ -->
    <section class="profile-section">
      <div class="section-head">
        <h2>❤️ Обране</h2>
        <?php if ($stats['wishCount'] > 4): ?>
        <a href="<?= SITE_URL ?>/wishlist" class="section-link">Переглянути всі →</a>
        <?php endif; ?>
      </div>
      <?php if (empty($wishlist)): ?>
        <div class="profile-empty">
          <span>❤️</span><p>Обране порожнє</p>
          <a href="<?= SITE_URL ?>/catalog" class="btn btn-primary btn-sm">Знайти книги</a>
        </div>
      <?php else: ?>
        <div class="wish-mini-grid">
          <?php foreach (array_slice($wishlist, 0, 4) as $w): ?>
          <a href="<?= SITE_URL ?>/book/<?= $w['slug'] ?>" class="wish-mini-card">
            <div class="wish-mini-cover" style="background:<?= sprintf('hsl(%d,55%%,65%%)', abs(crc32($w['title'])) % 360) ?>">
              <span><?= mb_substr($w['title'], 0, 20) ?></span>
            </div>
            <div class="wish-mini-info">
              <strong><?= htmlspecialchars(mb_substr($w['title'], 0, 30)) ?><?= mb_strlen($w['title'])>30?'…':'' ?></strong>
              <span><?= number_format($w['price'], 0) ?> грн</span>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- МОЇ ВІДГУКИ -->
    <section class="profile-section profile-section-full">
      <div class="section-head">
        <h2>⭐ Мої відгуки</h2>
      </div>
      <?php if (empty($myReviews)): ?>
        <div class="profile-empty">
          <span>⭐</span><p>Ви ще не залишали відгуків</p>
        </div>
      <?php else: ?>
        <div class="my-reviews-list">
          <?php foreach ($myReviews as $r): ?>
          <div class="my-review-card">
            <div class="my-review-book">
              <a href="<?= SITE_URL ?>/book/<?= $r['book_slug'] ?>"><?= htmlspecialchars($r['book_title']) ?></a>
            </div>
            <div class="my-review-stars">
              <?php for ($i=1;$i<=5;$i++): ?><span class="star <?= $i<=$r['rating']?'filled':'' ?>">★</span><?php endfor; ?>
            </div>
            <div class="my-review-text"><?= htmlspecialchars(mb_substr($r['comment'], 0, 120)) ?><?= mb_strlen($r['comment'])>120?'…':'' ?></div>
            <div class="my-review-meta">
              <?= date('d.m.Y', strtotime($r['created_at'])) ?> ·
              <span class="<?= $r['is_approved'] ? 'approved' : 'pending' ?>">
                <?= $r['is_approved'] ? '✓ Схвалено' : '⏳ На модерації' ?>
              </span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

  </div>
</div>
