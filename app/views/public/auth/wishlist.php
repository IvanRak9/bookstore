<?php $pageTitle = 'Моє обране'; ?>
<div class="page-banner">
  <div class="container">
    <h1>❤️ Моє обране</h1>
    <p><?= count($items) ?> книг<?= count($items) === 1 ? 'а' : (count($items) < 5 ? 'и' : '') ?> в обраному</p>
  </div>
</div>
<div class="container py-4">
  <?php if (empty($items)): ?>
  <div class="empty-state">
    <span>❤️</span>
    <p>Ви ще нічого не додали до обраного</p>
    <a href="<?= SITE_URL ?>/catalog" class="btn btn-primary">Перейти до каталогу</a>
  </div>
  <?php else: ?>
  <div class="books-grid">
    <?php foreach ($items as $book): ?>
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
          <?php if ($book['old_price']): ?><span class="price-old"><?= number_format($book['old_price'], 0) ?> грн</span><?php endif; ?>
        </div>
        <div style="display:flex;gap:.5rem;margin-top:.25rem">
          <button class="btn btn-primary btn-sm" style="flex:1"
            onclick="addToCart(<?= $book['id'] ?>, '<?= htmlspecialchars(addslashes($book['title'])) ?>', <?= $book['price'] ?>)">
            🛒 До кошика
          </button>
          <button class="btn btn-outline btn-sm wish-remove-btn"
            onclick="removeWish(<?= $book['id'] ?>, this)"
            title="Видалити з обраного"
            style="border-color:#e0a0aa;color:#c0392b">
            ❤️ Видалити
          </button>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div style="margin-top:2rem;text-align:center">
    <a href="<?= SITE_URL ?>/profile" class="btn btn-outline">← Назад до профілю</a>
  </div>
</div>
<script>
const WISH_TOGGLE_URL = '<?= SITE_URL ?>/api/wishlist/toggle';

async function removeWish(bookId, btn) {
  // Візуально одразу показуємо видалення
  const card = btn.closest('article') || btn.closest('.book-card');
  if (!card) return;

  btn.disabled = true;
  btn.textContent = '⏳';

  try {
    const fd = new FormData();
    fd.append('book_id', bookId);
    const res = await fetch(WISH_TOGGLE_URL, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    });
    const d = await res.json();
    if (d.success && !d.in_wishlist) {
      // Анімація зникнення
      card.style.transition = 'opacity .35s, transform .35s';
      card.style.opacity = '0';
      card.style.transform = 'scale(.9)';
      setTimeout(() => {
        card.remove();
        // Показати повідомлення якщо список порожній
        const grid = document.querySelector('.books-grid');
        if (grid && !grid.querySelector('article')) {
          grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1"><span>❤️</span><p>Обране порожнє</p><a href="<?= SITE_URL ?>/catalog" class="btn btn-primary">Перейти до каталогу</a></div>';
        }
      }, 350);
    } else if (d.success && d.in_wishlist) {
      // Якось потрапило сюди повторно — кнопка вже в обраному
      btn.disabled = false;
      btn.textContent = '❤️';
    } else {
      btn.disabled = false;
      btn.textContent = '❤️';
      alert(d.message || 'Помилка. Спробуйте ще раз.');
    }
  } catch(err) {
    console.error('Wishlist remove error:', err);
    btn.disabled = false;
    btn.textContent = '❤️';
    alert('Помилка з\'єднання.');
  }
}
</script>
