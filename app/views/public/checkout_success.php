<?php $pageTitle = 'Замовлення оформлено'; ?>
<div class="container py-4" style="text-align:center;max-width:600px">
  <div class="success-box">
    <div class="success-icon">🎉</div>
    <h1>Замовлення прийнято!</h1>
    <p>Дякуємо за покупку! Ваше замовлення <strong><?= htmlspecialchars($orderNumber) ?></strong> успішно оформлено.</p>
    <div class="success-total">Сума: <strong><?= number_format($total, 2) ?> грн</strong></div>
    <p style="color:var(--text-muted);margin-top:.75rem">Наш менеджер зв'яжеться з вами найближчим часом для підтвердження.</p>
    <div style="display:flex;gap:1rem;justify-content:center;margin-top:2rem">
      <a href="<?= SITE_URL ?>/" class="btn btn-outline">На головну</a>
      <a href="<?= SITE_URL ?>/catalog" class="btn btn-primary">Продовжити покупки</a>
    </div>
  </div>
</div>
<script>
// Очищаємо кошик після успішного замовлення
// (чекаємо DOMContentLoaded, щоб main.js встиг визначити updateCartBadge)
document.addEventListener('DOMContentLoaded', () => {
  localStorage.removeItem('bk_cart');
  if (typeof updateCartBadge === 'function') updateCartBadge();
});
</script>
