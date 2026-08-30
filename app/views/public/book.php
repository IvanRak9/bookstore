<?php $pageTitle = htmlspecialchars($book['title']); ?>
<div class="container book-detail py-4">
  <div class="book-detail-layout">
    <div class="book-detail-cover">
      <div class="book-cover-lg" style="background:<?= sprintf('hsl(%d,55%%,65%%)', abs(crc32($book['title'])) % 360) ?>">
        <span><?= htmlspecialchars($book['title']) ?></span>
      </div>
      <?php if ($book['stock_qty'] > 0): ?>
        <div class="stock-badge in-stock">✓ В наявності (<?= $book['stock_qty'] ?> шт.)</div>
      <?php else: ?>
        <div class="stock-badge out-of-stock">✗ Немає в наявності</div>
      <?php endif; ?>
      <?php if ($book['stock_qty'] > 0): ?>
      <button class="btn btn-primary" style="width:100%;margin-top:.75rem;font-size:1rem"
        onclick="addToCart(<?= $book['id'] ?>, '<?= htmlspecialchars(addslashes($book['title'])) ?>', <?= $book['price'] ?>)">
        🛒 Додати до кошика
      </button>
      <?php endif; ?>
      <button class="btn btn-outline wish-btn" id="wishBtn"
        onclick="toggleWish(<?= $book['id'] ?>)"
        title="Додати в обране">
        <?php if (isset($_SESSION['user_id']) && isset($inWishlist) && $inWishlist): ?>
          ❤️ В обраному
        <?php else: ?>
          🤍 Додати в обране
        <?php endif; ?>
      </button>
    </div>
    <div class="book-detail-info">
      <div class="book-category"><?= htmlspecialchars($book['category_name']) ?></div>
      <h1><?= htmlspecialchars($book['title']) ?></h1>
      <div class="book-author-lg">Автор: <strong><?= htmlspecialchars($book['author_name']) ?></strong></div>

      <?php if ($avgRating > 0): ?>
      <div class="avg-rating">
        <?php for ($i=1;$i<=5;$i++): ?>
        <span class="star <?= $i <= round($avgRating) ? 'filled' : '' ?>">★</span>
        <?php endfor; ?>
        <span class="rating-num"><?= $avgRating ?> / 5</span>
        <span class="rating-count">(<?= count($reviews) ?> відгук<?= count($reviews) > 1 ? 'ів' : '' ?>)</span>
      </div>
      <?php endif; ?>

      <div class="book-price-lg">
        <?= number_format($book['price'], 2, '.', ' ') ?> грн
        <?php if ($book['old_price']): ?><span class="price-old"><?= number_format($book['old_price'], 2, '.', ' ') ?> грн</span><?php endif; ?>
      </div>
      <table class="book-meta-table">
        <?php if ($book['isbn']): ?><tr><td>ISBN</td><td><?= htmlspecialchars($book['isbn']) ?></td></tr><?php endif; ?>
        <?php if ($book['pages']): ?><tr><td>Сторінок</td><td><?= $book['pages'] ?></td></tr><?php endif; ?>
        <?php if ($book['year_published']): ?><tr><td>Рік</td><td><?= $book['year_published'] ?></td></tr><?php endif; ?>
        <?php if ($book['language']): ?><tr><td>Мова</td><td><?= htmlspecialchars($book['language']) ?></td></tr><?php endif; ?>
        <?php if ($book['publisher']): ?><tr><td>Видавець</td><td><?= htmlspecialchars($book['publisher']) ?></td></tr><?php endif; ?>
        <tr><td>Кількість</td><td><?= $book['stock_qty'] > 0 ? $book['stock_qty'].' шт.' : 'Немає' ?></td></tr>
      </table>
      <?php if ($book['description']): ?>
      <div class="book-description"><h3>Опис</h3><p><?= nl2br(htmlspecialchars($book['description'])) ?></p></div>
      <?php endif; ?>
      <a href="<?= SITE_URL ?>/catalog" class="btn btn-outline mt-2">← Назад до каталогу</a>
    </div>
  </div>

  <!-- ВІДГУКИ -->
  <div class="reviews-section">
    <h2>Відгуки читачів</h2>
    <?php if ($reviewMsg === 'success'): ?>
    <div class="alert alert-success">✓ Дякуємо! Ваш відгук надіслано на модерацію.</div>
    <?php elseif ($reviewMsg === 'error'): ?>
    <div class="alert alert-error">✗ Будь ласка, заповніть усі поля.</div>
    <?php endif; ?>
    <div class="reviews-layout">
      <div class="reviews-list">
        <?php if (empty($reviews)): ?>
        <p class="no-reviews">Поки що відгуків немає. Будьте першим!</p>
        <?php else: ?>
        <?php foreach ($reviews as $r): ?>
        <div class="review-card">
          <div class="review-header">
            <strong><?= htmlspecialchars($r['author_name']) ?></strong>
            <div class="review-stars">
              <?php for ($i=1;$i<=5;$i++): ?>
              <span class="star <?= $i <= $r['rating'] ? 'filled' : '' ?>">★</span>
              <?php endfor; ?>
            </div>
            <time><?= date('d.m.Y', strtotime($r['created_at'])) ?></time>
          </div>
          <p><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div class="review-form-wrap">
        <h3>Залишити відгук</h3>
        <form method="POST" action="<?= SITE_URL ?>/book/<?= $book['slug'] ?>" class="review-form">
          <input type="hidden" name="action" value="add_review">
          <div class="form-group">
            <label>Ваше ім'я *</label>
            <input type="text" name="author_name" class="form-input" placeholder="Наприклад: Олена К." required>
          </div>
          <div class="form-group">
            <label>Оцінка *</label>
            <div class="star-rating-input" id="starInput">
              <?php for ($i=1;$i<=5;$i++): ?>
              <span class="star-btn" data-value="<?= $i ?>">★</span>
              <?php endfor; ?>
            </div>
            <input type="hidden" name="rating" id="ratingVal" value="0">
          </div>
          <div class="form-group">
            <label>Коментар *</label>
            <textarea name="comment" class="form-input" rows="4" placeholder="Ваша думка про книгу…" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%" onclick="
          if (!document.getElementById('ratingVal').value || document.getElementById('ratingVal').value=='0'){
            alert('Будь ласка, оберіть оцінку (зірочки)');return false;
          }">Надіслати відгук</button>
        </form>
      </div>
    </div>
  </div>

  <!-- СХОЖІ КНИГИ -->
  <?php if (!empty($related)): ?>
  <div class="related-books">
    <h2>Схожі книги</h2>
    <div class="books-grid books-grid-sm">
      <?php foreach ($related as $r): ?>
      <article class="book-card">
        <a href="<?= SITE_URL ?>/book/<?= $r['slug'] ?>" class="book-cover-link">
          <div class="book-cover" style="background:<?= sprintf('hsl(%d,55%%,65%%)', abs(crc32($r['title'])) % 360) ?>"><span class="cover-title"><?= htmlspecialchars($r['title']) ?></span></div>
        </a>
        <div class="book-info">
          <h3><a href="<?= SITE_URL ?>/book/<?= $r['slug'] ?>"><?= htmlspecialchars($r['title']) ?></a></h3>
          <div class="book-author"><?= htmlspecialchars($r['author_name']) ?></div>
          <span class="price"><?= number_format($r['price'], 0) ?> грн</span>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>


<script>
// ── ОБРАНЕ (ВІШЛІСТ) ─────────────────────────────────────────
const WISH_URL = '<?= SITE_URL ?>/api/wishlist/toggle';
const LOGIN_URL = '<?= SITE_URL ?>/login';

async function toggleWish(bookId) {
  const btn = document.getElementById('wishBtn');
  if (!btn) return;

  btn.disabled = true;
  btn.style.opacity = '.6';

  try {
    const fd = new FormData();
    fd.append('book_id', bookId);

    const res = await fetch(WISH_URL, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    });

    if (res.status === 401) {
      // Не авторизований — редирект на вхід
      window.location.href = LOGIN_URL + '?redirect=' + encodeURIComponent(window.location.pathname);
      return;
    }

    const data = await res.json();

    if (data.success) {
      if (data.in_wishlist) {
        btn.innerHTML = '❤️ В обраному';
        btn.classList.add('wish-active');
      } else {
        btn.innerHTML = '🤍 Додати в обране';
        btn.classList.remove('wish-active');
      }
    } else {
      alert(data.message || 'Помилка. Спробуйте ще раз.');
    }
  } catch (err) {
    console.error('Wishlist error:', err);
    alert('Помилка з\'єднання. Перевірте інтернет.');
  } finally {
    btn.disabled = false;
    btn.style.opacity = '1';
  }
}
</script>
