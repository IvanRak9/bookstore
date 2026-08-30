<?php $pageTitle = 'Реєстрація'; ?>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-logo">📚</div>
      <h1>Створити акаунт</h1>
      <p>Вже маєте акаунт? <a href="<?= SITE_URL ?>/login">Увійти →</a></p>
    </div>

    <form method="POST" action="<?= SITE_URL ?>/register" class="auth-form" novalidate>
      <div class="form-group <?= isset($errors['username']) ? 'has-error' : '' ?>">
        <label>Логін *</label>
        <input type="text" name="username" class="form-input"
               value="<?= htmlspecialchars($old['username'] ?? '') ?>"
               placeholder="Лише латиниця, цифри та _" required autofocus>
        <?php if (isset($errors['username'])): ?>
          <span class="field-error">⚠ <?= $errors['username'] ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group <?= isset($errors['email']) ? 'has-error' : '' ?>">
        <label>Email *</label>
        <input type="email" name="email" class="form-input"
               value="<?= htmlspecialchars($old['email'] ?? '') ?>"
               placeholder="example@mail.com" required>
        <?php if (isset($errors['email'])): ?>
          <span class="field-error">⚠ <?= $errors['email'] ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label>Ім'я та прізвище</label>
        <input type="text" name="full_name" class="form-input"
               value="<?= htmlspecialchars($old['fullName'] ?? '') ?>"
               placeholder="Необов'язково">
      </div>

      <div class="form-row-2">
        <div class="form-group <?= isset($errors['password']) ? 'has-error' : '' ?>">
          <label>Пароль *</label>
          <div class="input-with-toggle">
            <input type="password" name="password" id="regPass" class="form-input" placeholder="Мін. 6 символів" required>
            <button type="button" class="toggle-pass" onclick="togglePass('regPass',this)">👁</button>
          </div>
          <?php if (isset($errors['password'])): ?>
            <span class="field-error">⚠ <?= $errors['password'] ?></span>
          <?php endif; ?>
        </div>
        <div class="form-group <?= isset($errors['password2']) ? 'has-error' : '' ?>">
          <label>Повторіть пароль *</label>
          <div class="input-with-toggle">
            <input type="password" name="password2" id="regPass2" class="form-input" placeholder="Ще раз" required>
            <button type="button" class="toggle-pass" onclick="togglePass('regPass2',this)">👁</button>
          </div>
          <?php if (isset($errors['password2'])): ?>
            <span class="field-error">⚠ <?= $errors['password2'] ?></span>
          <?php endif; ?>
        </div>
      </div>

      <div class="pass-strength" id="passStrength"><div class="strength-bar"></div></div>

      <button type="submit" class="btn btn-primary btn-auth">Зареєструватись</button>
    </form>

    <div class="auth-divider"><span>або</span></div>
    <a href="<?= SITE_URL ?>/" class="btn btn-ghost-dark btn-auth">← Повернутись на сайт</a>
  </div>
</div>
<script>
function togglePass(id, btn) {
  const inp = document.getElementById(id);
  const show = inp.type === 'password';
  inp.type = show ? 'text' : 'password';
  btn.textContent = show ? '🙈' : '👁';
}
// Strength meter
document.getElementById('regPass')?.addEventListener('input', function() {
  const val = this.value;
  const bar = document.querySelector('.strength-bar');
  if (!bar) return;
  let score = 0;
  if (val.length >= 6) score++;
  if (val.length >= 10) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const labels = ['','Слабкий','Слабкий','Середній','Добрий','Відмінний'];
  const colors = ['','#e74c3c','#e67e22','#f39c12','#27ae60','#2ecc71'];
  bar.style.width = (score * 20) + '%';
  bar.style.background = colors[score] || '#ddd';
  bar.title = labels[score] || '';
});
</script>
