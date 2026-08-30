<?php $pageTitle = 'Головна'; ?>
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <p class="hero-eyebrow">Ваш літературний простір</p>
      <h1 class="hero-title">Світ книг<br><em>у вашому домі</em></h1>
      <p class="hero-sub">Тисячі творів українських та зарубіжних авторів. Романи, поезія, детективи.</p>
      <div class="hero-cta">
        <a href="<?= SITE_URL ?>/catalog" class="btn btn-primary btn-lg">Переглянути каталог</a>
        <a href="<?= SITE_URL ?>/news" class="btn btn-ghost btn-lg">Новини</a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="book-stack">
        <div class="book-card-3d b1"><span>Маруся Чурай</span></div>
        <div class="book-card-3d b2"><span>Ворошиловград</span></div>
        <div class="book-card-3d b3"><span>Польові дослідження</span></div>
      </div>
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <h2 class="section-title">Жанри та категорії</h2>
    <div class="categories-grid">
      <?php $catIcons=['Романи'=>'📖','Детективи'=>'🔍','Фантастика'=>'🚀','Поезія'=>'🌸','Для дітей'=>'🎨']; ?>
      <?php foreach ($categories as $cat): ?>
      <a href="<?= SITE_URL ?>/catalog?category=<?= $cat['id'] ?>" class="category-card">
        <span class="cat-emoji"><?= $catIcons[$cat['name']] ?? '📚' ?></span>
        <strong><?= htmlspecialchars($cat['name']) ?></strong>
        <?php if ($cat['description']): ?><small><?= htmlspecialchars($cat['description']) ?></small><?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="section section-dark">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Рекомендовані книги</h2>
      <a href="<?= SITE_URL ?>/catalog" class="link-more">Весь каталог →</a>
    </div>
    <div class="books-grid">
      <?php foreach ($featured as $book): ?>
      <article class="book-card">
        <a href="<?= SITE_URL ?>/book/<?= $book['slug'] ?>" class="book-cover-link">
          <div class="book-cover" style="background:<?= sprintf('hsl(%d,55%%,65%%)', abs(crc32($book['title'])) % 360) ?>">
            <span class="cover-title"><?= htmlspecialchars($book['title']) ?></span>
          </div>
        </a>
        <div class="book-info">
          <div class="book-category"><?= htmlspecialchars($book['category_name']) ?></div>
          <h3><a href="<?= SITE_URL ?>/book/<?= $book['slug'] ?>"><?= htmlspecialchars($book['title']) ?></a></h3>
          <div class="book-author"><?= htmlspecialchars($book['author_name']) ?></div>
          <div class="book-price-row">
            <span class="price"><?= number_format($book['price'], 0, '.', ' ') ?> грн</span>
            <?php if ($book['old_price']): ?><span class="price-old"><?= number_format($book['old_price'], 0, '.', ' ') ?> грн</span><?php endif; ?>
          </div>
          <a href="<?= SITE_URL ?>/book/<?= $book['slug'] ?>" class="btn btn-primary btn-sm">Детальніше</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php if (!empty($news)): ?>
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Останні новини</h2>
      <a href="<?= SITE_URL ?>/news" class="link-more">Всі новини →</a>
    </div>
    <div class="news-grid">
      <?php foreach ($news as $item): ?>
      <article class="news-card">
        <div class="news-meta"><time><?= date('d.m.Y', strtotime($item['published_at'])) ?></time></div>
        <h3><a href="<?= SITE_URL ?>/news/<?= $item['slug'] ?>"><?= htmlspecialchars($item['title']) ?></a></h3>
        <p><?= htmlspecialchars($item['excerpt'] ?? '') ?></p>
        <a href="<?= SITE_URL ?>/news/<?= $item['slug'] ?>" class="link-read">Читати далі →</a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<section class="cta-banner">
  <div class="container">
    <h2>Не знаєте що почитати?</h2>
    <p>Скористайтеся пошуком або перегляньте каталог за жанрами</p>
    <a href="<?= SITE_URL ?>/catalog" class="btn btn-primary btn-lg">Знайти книгу</a>
  </div>
</section>
