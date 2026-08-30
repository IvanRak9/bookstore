<?php $pageTitle = 'Фотогалерея'; ?>
<div class="page-banner"><div class="container"><h1>Фотогалерея</h1></div></div>
<div class="container py-4">

<?php if (empty($photos)): ?>
  <div class="empty-state"><span>🖼️</span><p>Галерея порожня</p></div>
<?php else: ?>

  <?php
  // Групуємо фото по альбомах
  $grouped = [];
  foreach ($photos as $photo) {
      $grouped[$photo['album']][] = $photo;
  }
  ?>

  <!-- Навігація по альбомах -->
  <div class="album-nav">
    <?php foreach ($grouped as $albumName => $albumPhotos): ?>
    <a href="#album-<?= htmlspecialchars(preg_replace('/[^a-zA-Z0-9]/', '-', $albumName)) ?>" class="album-nav-btn">
      <?= htmlspecialchars($albumName) ?>
      <span class="album-count"><?= count($albumPhotos) ?></span>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- Контент кожного альбому окремо -->
  <?php foreach ($grouped as $albumName => $albumPhotos): ?>
  <section class="album-section" id="album-<?= htmlspecialchars(preg_replace('/[^a-zA-Z0-9]/', '-', $albumName)) ?>">
    <div class="album-section-header">
      <h2 class="album-section-title">
        <span class="album-section-icon">🖼️</span>
        <?= htmlspecialchars($albumName) ?>
      </h2>
      <span class="album-badge-sm"><?= count($albumPhotos) ?> фото</span>
    </div>
    <div class="gallery-grid-new">
      <?php foreach ($albumPhotos as $photo): ?>
      <div class="gallery-item-new">
        <div class="gallery-placeholder-new"
          style="background:linear-gradient(135deg,<?= sprintf('hsl(%d,50%%,65%%)', abs(crc32($photo['title'])) % 360) ?>,<?= sprintf('hsl(%d,50%%,55%%)', (abs(crc32($photo['title'])) + 40) % 360) ?>)">
          <span class="gallery-icon-new">🖼️</span>
          <span class="gallery-label-new"><?= htmlspecialchars($photo['title']) ?></span>
        </div>
        <?php if ($photo['description']): ?>
        <div class="gallery-item-info">
          <p><?= htmlspecialchars($photo['description']) ?></p>
        </div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endforeach; ?>

<?php endif; ?>
</div>
