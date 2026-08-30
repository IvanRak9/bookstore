<?php $pageTitle = 'Каталог книг'; ?>
<div class="page-banner"><div class="container"><h1>Каталог книг</h1></div></div>
<div class="container catalog-layout">
  <aside class="catalog-sidebar">
    <div class="sidebar-content">
    <h3>Категорії</h3>
    <ul class="filter-list">
      <li><a href="<?= SITE_URL ?>/catalog" class="<?= empty($filters['category_id']) ? 'active' : '' ?>">Всі книги</a></li>
      <?php foreach ($categories as $cat): ?>
      <li><a href="<?= SITE_URL ?>/catalog?category=<?= $cat['id'] ?><?= !empty($filters['sort']) ? '&sort='.$filters['sort'] : '' ?>" class="<?= $filters['category_id'] == $cat['id'] ? 'active' : '' ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <h3>Пошук</h3>
    <form method="get" action="<?= SITE_URL ?>/catalog">
      <?php if (!empty($filters['category_id'])): ?><input type="hidden" name="category" value="<?= $filters['category_id'] ?>"><?php endif; ?>
      <input type="text" name="search" value="<?= htmlspecialchars($filters['search']) ?>" placeholder="Назва або автор…" class="form-input">
      <button type="submit" class="btn btn-primary btn-sm mt-1" style="width:100%">Знайти</button>
    </form>
    </div><!-- /.sidebar-content -->
  </aside>
  <div class="catalog-main">
    <div class="catalog-top">
      <span>Знайдено: <strong><?= $pagination['total'] ?></strong> книг</span>
      <div class="sort-bar">
        <label>Сортування:</label>
        <select class="sort-select" onchange="applySort(this.value)">
          <option value="newest" <?= $sort==='newest'?'selected':'' ?>>Новинки</option>
          <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Ціна ↑</option>
          <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Ціна ↓</option>
          <option value="title" <?= $sort==='title'?'selected':'' ?>>Назва А-Я</option>
          <option value="rating" <?= $sort==='rating'?'selected':'' ?>>Рейтинг</option>
        </select>
      </div>
    </div>
    <?php if (empty($books)): ?>
    <div class="empty-state"><span>📚</span><p>Книги не знайдено</p><a href="<?= SITE_URL ?>/catalog" class="btn btn-primary">Скинути фільтри</a></div>
    <?php else: ?>
    <div class="books-grid">
      <?php foreach ($books as $book): ?>
      <article class="book-card">
        <a href="<?= SITE_URL ?>/book/<?= $book['slug'] ?>" class="book-cover-link">
          <div class="book-cover" style="background:<?= sprintf('hsl(%d,55%%,65%%)', abs(crc32($book['title'])) % 360) ?>">
            <?php if ($book['old_price']): ?><span class="discount-badge">-<?= round((1-$book['price']/$book['old_price'])*100) ?>%</span><?php endif; ?>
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
          <div class="book-card-actions">
            <button class="btn btn-primary btn-sm" onclick="addToCart(<?= $book['id'] ?>, '<?= htmlspecialchars(addslashes($book['title'])) ?>', <?= $book['price'] ?>)">🛒 До кошика</button>
            <button class="btn btn-outline btn-sm wish-card-btn" onclick="toggleWishCard(this, <?= $book['id'] ?>)" title="Обране">🤍</button>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if ($pagination['total_pages'] > 1): ?>
    <div class="pagination">
      <?php for ($i=1; $i<=$pagination['total_pages']; $i++): ?>
      <a href="?page=<?= $i ?><?= !empty($filters['category_id']) ? '&category='.$filters['category_id'] : '' ?><?= !empty($filters['search']) ? '&search='.urlencode($filters['search']) : '' ?>&sort=<?= $sort ?>" class="page-btn <?= $i==$pagination['current'] ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
<script>
function applySort(val) {
  const url = new URL(window.location);
  url.searchParams.set('sort', val);
  url.searchParams.delete('page');
  window.location = url.toString();
}
</script>

<script>
const WISH_API = '<?= SITE_URL ?>/api/wishlist/toggle';
const LOGIN_PAGE = '<?= SITE_URL ?>/login';

async function toggleWishCard(btn, bookId) {
  try {
    const fd = new FormData();
    fd.append('book_id', bookId);
    const res = await fetch(WISH_API, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    });
    if (res.status === 401) {
      window.location.href = LOGIN_PAGE;
      return;
    }
    const d = await res.json();
    if (d.success) {
      btn.textContent = d.in_wishlist ? '❤️' : '🤍';
      btn.title = d.in_wishlist ? 'Видалити з обраного' : 'Додати в обране';
    }
  } catch(e) {
    console.error(e);
  }
}
</script>
