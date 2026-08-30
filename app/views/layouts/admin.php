<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>Адмін — КнигаКрай</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/admin.css">
</head>
<body>
<?php if (isset($_SESSION['admin_id'])): ?>
<div class="admin-layout">

    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-logo">
            <span>📚</span><span>КнигаКрай</span>
        </div>
        <div class="sidebar-user">
            <div class="user-avatar"><?= mb_substr($_SESSION['admin_name'] ?? 'A', 0, 1) ?></div>
            <div class="user-info">
                <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? '') ?></strong>
                <small>Адміністратор</small>
            </div>
        </div>
        <nav class="sidebar-nav">
            <?php $uri = $_SERVER['REQUEST_URI']; ?>
            <a href="<?= SITE_URL ?>/admin/dashboard"   class="nav-item <?= str_contains($uri,'dashboard') ?'active':'' ?>"><span class="nav-icon">📊</span> Панель</a>
            <a href="<?= SITE_URL ?>/admin/books"       class="nav-item <?= str_contains($uri,'/books')    ?'active':'' ?>"><span class="nav-icon">📖</span> Книги</a>
            <a href="<?= SITE_URL ?>/admin/categories"  class="nav-item <?= str_contains($uri,'categor')   ?'active':'' ?>"><span class="nav-icon">🗂️</span> Категорії</a>
            <a href="<?= SITE_URL ?>/admin/authors"     class="nav-item <?= str_contains($uri,'author')    ?'active':'' ?>"><span class="nav-icon">✍️</span> Автори</a>
            <a href="<?= SITE_URL ?>/admin/orders"      class="nav-item <?= str_contains($uri,'order')     ?'active':'' ?>"><span class="nav-icon">🛒</span> Замовлення</a>
            <a href="<?= SITE_URL ?>/admin/users"       class="nav-item <?= str_contains($uri,'users')     ?'active':'' ?>"><span class="nav-icon">👥</span> Користувачі</a>
            <a href="<?= SITE_URL ?>/admin/news"        class="nav-item <?= str_contains($uri,'/news')     ?'active':'' ?>"><span class="nav-icon">📰</span> Новини</a>
            <a href="<?= SITE_URL ?>/admin/gallery"     class="nav-item <?= str_contains($uri,'gallery')   ?'active':'' ?>"><span class="nav-icon">🖼️</span> Галерея</a>
            <a href="<?= SITE_URL ?>/admin/reviews"     class="nav-item <?= str_contains($uri,'review')    ?'active':'' ?>"><span class="nav-icon">⭐</span> Відгуки</a>
            <a href="<?= SITE_URL ?>/admin/pages"       class="nav-item <?= str_contains($uri,'/pages')    ?'active':'' ?>"><span class="nav-icon">📄</span> Сторінки</a>
            <div class="nav-divider"></div>
            <a href="<?= SITE_URL ?>/"              class="nav-item" target="_blank"><span class="nav-icon">🌐</span> На сайт</a>
            <a href="<?= SITE_URL ?>/admin/logout"  class="nav-item nav-logout"><span class="nav-icon">🚪</span> Вийти</a>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle" title="Меню">☰</button>
            <div class="topbar-title"><?= $pageTitle ?? 'Адмін-панель' ?></div>
            <div class="topbar-actions"><span class="status-dot"></span> Онлайн</div>
        </header>
        <div class="admin-content">
            <div id="toast-container"></div>
            <?= $content ?>
        </div>
    </div>

</div>
<?php else: ?>
<div class="auth-wrapper"><?= $content ?></div>
<?php endif; ?>
<script src="<?= SITE_URL ?>/js/admin.js"></script>
</body>
</html>