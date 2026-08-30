<?php $pageTitle = htmlspecialchars($item['title']); ?>
<div class="page-banner"><div class="container"><h1><?= htmlspecialchars($item['title']) ?></h1>
  <p class="meta"><?= date('d.m.Y', strtotime($item['published_at'])) ?> · <?= htmlspecialchars($item['admin_name']) ?></p>
</div></div>
<div class="container news-layout py-4">
  <article class="news-article">
    <?= nl2br(htmlspecialchars($item['content'])) ?>
  </article>
  <aside class="news-sidebar">
    <h3>Інші новини</h3>
    <?php foreach ($recent as $r): ?>
      <?php if ($r['id'] == $item['id']) continue; ?>
      <a href="<?= SITE_URL ?>/news/<?= $r['slug'] ?>" class="sidebar-news-item">
        <strong><?= htmlspecialchars($r['title']) ?></strong>
        <small><?= date('d.m.Y', strtotime($r['published_at'])) ?></small>
      </a>
    <?php endforeach; ?>
  </aside>
</div>
