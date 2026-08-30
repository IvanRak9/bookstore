<?php
$pageTitle = 'Редагування профілю';
$avatarList = ['📚','🦁','🐺','🦊','🐻','🐼','🐨','🦝','🐸','🐧','🦋','🌻','🌺','⭐','🎭','🏆'];
?>
<div class="container py-4" style="max-width:800px">
  <div class="profile-edit-header">
    <a href="<?= SITE_URL ?>/profile" class="btn btn-outline btn-sm">← Назад до профілю</a>
    <h1>Редагування профілю</h1>
  </div>

  <?php if ($success): ?>
  <div class="alert alert-success">✓ Профіль успішно оновлено!</div>
  <?php endif; ?>

  <form method="POST" action="<?= SITE_URL ?>/profile/edit" class="profile-edit-form">

    <!-- АВАТАР -->
    <div class="edit-card">
      <h3>Аватар</h3>
      <p class="hint-text">Оберіть емодзі, що вас представляє</p>
      <div class="avatar-picker">
        <?php foreach ($avatarList as $av): ?>
        <label class="avatar-option <?= ($user['avatar'] ?? '📚') === $av ? 'selected' : '' ?>">
          <input type="radio" name="avatar" value="<?= $av ?>" <?= ($user['avatar'] ?? '📚') === $av ? 'checked' : '' ?>>
          <span><?= $av ?></span>
        </label>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- ОСОБИСТІ ДАНІ -->
    <div class="edit-card">
      <h3>Особисті дані</h3>
      <div class="form-row-2">
        <div class="form-group">
          <label>Логін</label>
          <input type="text" class="form-input" value="<?= htmlspecialchars($user['username']) ?>" disabled>
          <small class="hint-text">Логін змінити неможливо</small>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="text" class="form-input" value="<?= htmlspecialchars($user['email']) ?>" disabled>
        </div>
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label>Ім'я та прізвище</label>
          <input type="text" name="full_name" class="form-input" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" placeholder="Як до вас звертатись?">
        </div>
        <div class="form-group">
          <label>Телефон</label>
          <input type="tel" name="phone" class="form-input" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+380...">
        </div>
      </div>
      <div class="form-group">
        <label>Адреса доставки</label>
        <textarea name="address" class="form-input" rows="2" placeholder="Місто, відділення Нової Пошти або домашня адреса"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
      </div>
    </div>

    <!-- ЗМІНА ПАРОЛЯ -->
    <div class="edit-card">
      <h3>Зміна пароля</h3>
      <p class="hint-text">Залиште порожнім, якщо не бажаєте змінювати пароль</p>
      <div class="form-group <?= isset($errors['current_password']) ? 'has-error' : '' ?>">
        <label>Поточний пароль</label>
        <div class="input-with-toggle">
          <input type="password" name="current_password" id="curPass" class="form-input" placeholder="Введіть поточний пароль">
          <button type="button" class="toggle-pass" onclick="togglePass('curPass',this)">👁</button>
        </div>
        <?php if (isset($errors['current_password'])): ?><span class="field-error">⚠ <?= $errors['current_password'] ?></span><?php endif; ?>
      </div>
      <div class="form-row-2">
        <div class="form-group <?= isset($errors['new_password']) ? 'has-error' : '' ?>">
          <label>Новий пароль</label>
          <div class="input-with-toggle">
            <input type="password" name="new_password" id="newPass" class="form-input" placeholder="Мін. 6 символів">
            <button type="button" class="toggle-pass" onclick="togglePass('newPass',this)">👁</button>
          </div>
          <?php if (isset($errors['new_password'])): ?><span class="field-error">⚠ <?= $errors['new_password'] ?></span><?php endif; ?>
        </div>
        <div class="form-group <?= isset($errors['new_password2']) ? 'has-error' : '' ?>">
          <label>Повторіть пароль</label>
          <div class="input-with-toggle">
            <input type="password" name="new_password2" id="newPass2" class="form-input" placeholder="Ще раз">
            <button type="button" class="toggle-pass" onclick="togglePass('newPass2',this)">👁</button>
          </div>
          <?php if (isset($errors['new_password2'])): ?><span class="field-error">⚠ <?= $errors['new_password2'] ?></span><?php endif; ?>
        </div>
      </div>
    </div>

    <div class="edit-actions">
      <a href="<?= SITE_URL ?>/profile" class="btn btn-outline">Скасувати</a>
      <button type="submit" class="btn btn-primary">💾 Зберегти зміни</button>
    </div>
  </form>
</div>
<script>
function togglePass(id, btn) {
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  btn.textContent = inp.type === 'text' ? '🙈' : '👁';
}
// Avatar picker highlight
document.querySelectorAll('.avatar-option input').forEach(inp => {
  inp.addEventListener('change', () => {
    document.querySelectorAll('.avatar-option').forEach(l => l.classList.remove('selected'));
    inp.closest('.avatar-option').classList.add('selected');
  });
});
</script>
