<?php $pageTitle = 'Кошик'; ?>
<div class="page-banner"><div class="container"><h1>🛒 Кошик</h1></div></div>
<div class="container py-4">
  <?php if (!empty($checkoutError)): ?><div class="alert alert-error"><?= htmlspecialchars($checkoutError) ?></div><?php endif; ?>
  <div class="cart-layout">
    <div class="cart-items" id="cartItems">
      <div class="empty-cart-msg" id="emptyCart" style="display:none">
        <div class="empty-state"><span>🛒</span><p>Кошик порожній</p><a href="<?= SITE_URL ?>/catalog" class="btn btn-primary">До каталогу</a></div>
      </div>
      <div id="cartList"></div>
    </div>
    <div class="cart-summary" id="cartSummary">
      <h3>Підсумок замовлення</h3>
      <div class="summary-row"><span>Товарів:</span><strong id="cartCount">0</strong></div>
      <div class="summary-row total-row"><span>Разом:</span><strong id="cartTotal">0 грн</strong></div>
      <a href="<?= SITE_URL ?>/checkout" class="btn btn-primary" style="width:100%;margin-top:1rem">Оформити замовлення</a>
      <a href="<?= SITE_URL ?>/catalog" class="btn btn-outline" style="width:100%;margin-top:.5rem">Продовжити покупки</a>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', async () => {
  renderCart();
  await refreshCartPrices('<?= SITE_URL ?>');
  renderCart();
});

function renderCart() {
  const cart = getCart();
  const list = document.getElementById('cartList');
  const empty = document.getElementById('emptyCart');
  const summary = document.getElementById('cartSummary');
  if (!cart.length) {
    list.innerHTML = '';
    empty.style.display = 'block';
    summary.style.display = 'none';
    return;
  }
  empty.style.display = 'none';
  summary.style.display = 'block';
  list.innerHTML = cart.map(item => `
    <div class="cart-item" id="ci-${item.id}">
      <div class="cart-item-cover" style="background:hsl(${Math.abs(hashCode(item.title)) % 360},55%,65%)">
        <span>${item.title.substring(0,20)}</span>
      </div>
      <div class="cart-item-info">
        <h4>${item.title}</h4>
        <div class="cart-item-price">${item.price.toFixed(2)} грн</div>
      </div>
      <div class="cart-item-qty">
        <button onclick="changeQty(${item.id}, -1)">−</button>
        <span>${item.qty}</span>
        <button onclick="changeQty(${item.id}, 1)">+</button>
      </div>
      <div class="cart-item-total">${(item.price * item.qty).toFixed(2)} грн</div>
      <button class="cart-remove" onclick="removeFromCart(${item.id})" title="Видалити">✕</button>
    </div>
  `).join('');
  const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
  document.getElementById('cartCount').textContent = cart.reduce((s,i)=>s+i.qty,0);
  document.getElementById('cartTotal').textContent = total.toFixed(2) + ' грн';
}

function hashCode(s) { return s.split('').reduce((a,c)=>Math.imul(31,a)+c.charCodeAt(0)|0,0); }

function changeQty(id, delta) {
  let cart = getCart();
  const item = cart.find(i => i.id === id);
  if (!item) return;
  item.qty = Math.max(1, item.qty + delta);
  saveCart(cart);
  renderCart();
  updateCartBadge();
}
function removeFromCart(id) {
  saveCart(getCart().filter(i => i.id !== id));
  renderCart();
  updateCartBadge();
}
</script>
