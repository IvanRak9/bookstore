<?php $pageTitle = 'Вхід в адмін-панель'; ?>
<div class="login-box">
  <div class="login-logo">📚 КнигаКрай</div>
  <h2>Вхід в адмін-панель</h2>
  <?php if (!empty($error)): ?>
  <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST" action="<?= SITE_URL ?>/admin/login">
    <div class="form-group">
      <label>Логін</label>
      <input type="text" name="username" class="form-input" placeholder="admin" required autofocus>
    </div>
    <div class="form-group">
      <label>Пароль</label>
      <input type="password" name="password" class="form-input" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%">Увійти</button>
  </form>
  <div class="login-hint">
    <small>Демо: <strong>admin</strong> / <strong>admin123</strong></small><br>
    <small style="color:#f39c12">Якщо не виходить — запустіть <a href="<?= SITE_URL ?>/setup.php" style="color:#e8b84d">setup.php</a></small>
  </div>
  <a href="<?= SITE_URL ?>/" class="login-back">← На сайт</a>
</div>
