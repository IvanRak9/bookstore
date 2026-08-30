<?php $pageTitle = 'Вхід'; ?>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-logo">📚</div>
      <h1>Вхід</h1>
      <p>Ще не маєте акаунту? <a href="<?= SITE_URL ?>/register">Зареєструватись →</a></p>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= SITE_URL ?>/login" class="auth-form">
      <div class="form-group">
        <label>Логін або Email <span style="font-weight:400;color:var(--text-muted)">(адмін або користувач)</span></label>
        <input type="text" name="login" class="form-input"
               placeholder="username або email@mail.com" required autofocus>
      </div>
      <div class="form-group">
        <label>Пароль</label>
        <div class="input-with-toggle">
          <input type="password" name="password" id="loginPass" class="form-input" placeholder="••••••••" required>
          <button type="button" class="toggle-pass" onclick="togglePass('loginPass',this)">👁</button>
        </div>
      </div>
      <div class="form-row-check">
        <label class="check-label">
          <input type="checkbox" name="remember"> Запам'ятати мене
        </label>
      </div>
      <button type="submit" class="btn btn-primary btn-auth">Увійти</button>
    </form>

    <div class="auth-divider"><span>або</span></div>
    <a href="<?= SITE_URL ?>/" class="btn btn-ghost-dark btn-auth">← Повернутись на сайт</a>

    <div class="demo-hint">
      <strong>👑 Адмін:</strong> admin / admin123<br>
      <strong>👤 Юзер:</strong> vasyl / admin123<br>
    </div>
  </div>
</div>
<script>
function togglePass(id, btn) {
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  btn.textContent = inp.type === 'text' ? '🙈' : '👁';
}
</script>
