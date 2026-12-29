<?php $pageTitle = 'Оформлення замовлення'; ?>
<div class="page-banner"><div class="container"><h1>Оформлення замовлення</h1></div></div>
<div class="container py-4">
  <div class="checkout-layout">
    <div class="checkout-form-wrap">
      <h2>Контактні дані</h2>
      <form method="POST" action="<?= SITE_URL ?>/checkout" id="checkoutForm">
        <input type="hidden" name="cart_data" id="cartDataInput">
        <div class="form-group"><label>Ім'я та прізвище *</label><input type="text" name="name" class="form-input" required></div>
        <div class="form-row">
          <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-input" required></div>
          <div class="form-group"><label>Телефон *</label><input type="tel" name="phone" class="form-input" placeholder="+380..." required></div>
        </div>
        <div class="form-group"><label>Адреса доставки</label><textarea name="address" class="form-input" rows="2" placeholder="Місто, відділення Нової Пошти або адреса"></textarea></div>
        <div class="form-group">
          <label>Спосіб оплати</label>
          <select name="payment" class="form-input">
            <option value="cash">Накладений платіж</option>
            <option value="card">Карткою онлайн</option>
          </select>
        </div>
        <div class="form-group"><label>Коментар до замовлення</label><textarea name="notes" class="form-input" rows="2"></textarea></div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%">Підтвердити замовлення →</button>
      </form>
    </div>
    <div class="checkout-summary">
      <h3>Ваше замовлення</h3>
      <div id="checkoutItems"></div>
      <div class="summary-row total-row" style="margin-top:1rem"><span>Разом:</span><strong id="checkoutTotal">0 грн</strong></div>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', async () => {
  if (!getCart().length) { window.location = '<?= SITE_URL ?>/cart'; return; }
  document.getElementById('checkoutForm').addEventListener('submit', () => {
    // Кошик очищається на сторінці успішного замовлення
    document.getElementById('cartDataInput').value = JSON.stringify(getCart());
  });
  await refreshCartPrices('<?= SITE_URL ?>');
  const cart = getCart();
  const items = document.getElementById('checkoutItems');
  items.innerHTML = cart.map(i =>
    `<div class="checkout-item"><span>${i.title} × ${i.qty}</span><span>${(i.price*i.qty).toFixed(2)} грн</span></div>`
  ).join('');
  const total = cart.reduce((s,i)=>s+i.price*i.qty,0);
  document.getElementById('checkoutTotal').textContent = total.toFixed(2) + ' грн';
});
</script>
