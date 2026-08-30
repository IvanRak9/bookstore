<?php $pageTitle = 'Новини'; ?>
<div class="page-banner"><div class="container"><h1>Новини</h1></div></div>
<div class="container py-4">
  <div class="news-grid news-grid-full">
    <?php foreach ($news as $item): ?>
    <article class="news-card">
      <div class="news-meta"><time><?= date('d.m.Y', strtotime($item['published_at'])) ?></time> · <?= (int)$item['views_count'] ?> переглядів</div>
      <h3><a href="<?= SITE_URL ?>/news/<?= $item['slug'] ?>"><?= htmlspecialchars($item['title']) ?></a></h3>
      <p><?= htmlspecialchars($item['excerpt'] ?? '') ?></p>
      <a href="<?= SITE_URL ?>/news/<?= $item['slug'] ?>" class="link-read">Читати далі →</a>
    </article>
    <?php endforeach; ?>
  </div>
</div>
