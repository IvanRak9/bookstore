<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>КнигаКрай</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
    <meta name="site-url" content="<?= SITE_URL ?>">
</head>
<body class="page-body">

<header class="site-header">
    <div class="container">
        <!-- Burger (mobile) -->
        <button class="burger-btn" id="burgerBtn" aria-label="Меню" aria-expanded="false">
            <span class="burger-line"></span>
            <span class="burger-line"></span>
            <span class="burger-line"></span>
        </button>

        <!-- Logo -->
        <a href="<?= SITE_URL ?>/" class="logo">
            <span class="logo-icon">📚</span>
            <span>КнигаКрай</span>
        </a>

        <!-- Nav -->
        <nav class="main-nav" id="mainNav">
            <button class="mobile-nav-close" id="mobileNavClose">✕</button>
            <?php
            // Прибираємо базовий шлях (для встановлення у підпапці, напр. localhost/bookstore/public)
            $cp = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $_scriptDirNav = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
            if ($_scriptDirNav && $_scriptDirNav !== '/' && str_starts_with($cp, $_scriptDirNav)) {
                $cp = substr($cp, strlen($_scriptDirNav)) ?: '/';
            }
            ?>
            <a href="<?= SITE_URL ?>/"              class="<?= ($cp==='/'||$cp==='') ? 'nav-active':'' ?>">Головна</a>
            <a href="<?= SITE_URL ?>/catalog"       class="<?= str_contains($cp,'/catalog')  ? 'nav-active':'' ?>">Каталог</a>
            <a href="<?= SITE_URL ?>/news"          class="<?= str_contains($cp,'/news')     ? 'nav-active':'' ?>">Новини</a>
            <a href="<?= SITE_URL ?>/gallery"       class="<?= str_contains($cp,'/gallery')  ? 'nav-active':'' ?>">Галерея</a>
            <a href="<?= SITE_URL ?>/page/about"    class="<?= str_contains($cp,'/about')    ? 'nav-active':'' ?>">Про нас</a>
            <a href="<?= SITE_URL ?>/page/contacts" class="<?= str_contains($cp,'/contacts') ? 'nav-active':'' ?>">Контакти</a>
        </nav>

        <!-- Overlay for mobile nav -->
        <div class="mobile-overlay" id="mobileOverlay"></div>

        <!-- Actions -->
        <div class="header-actions">
            <!-- Search -->
            <div class="search-wrap">
                <input type="text" id="live-search" placeholder="Пошук…" autocomplete="off">
                <div id="search-results" class="search-dropdown"></div>
            </div>

            <!-- Cart -->
            <a href="<?= SITE_URL ?>/cart" class="cart-btn" title="Кошик">
                <span class="cart-icon">🛒</span>
                <span class="cart-badge" id="cartBadge" style="display:none">0</span>
            </a>

            <!-- Auth -->
            <?php
            $isAdmin = isset($_SESSION['admin_id']);
            $isUser  = isset($_SESSION['user_id']);
            if ($isAdmin) {
                $hName   = $_SESSION['admin_name'] ?? 'Адмін';
                $hAvatar = '⚙️';
            } elseif ($isUser) {
                $hName   = $_SESSION['user_name'] ?? $_SESSION['user_username'] ?? '';
                $hAvatar = (isset($user) && $user['avatar']) ? $user['avatar'] : '📚';
            }
            ?>
            <?php if ($isAdmin || $isUser): ?>
            <div class="user-menu-wrap">
                <button class="user-menu-btn" id="userMenuBtn">
                    <span class="user-avatar-sm"><?= $hAvatar ?></span>
                    <span class="user-menu-name"><?= htmlspecialchars($hName) ?></span>
                    <span class="user-caret">▾</span>
                </button>
                <div class="user-dropdown" id="userDropdown">
                    <?php if ($isAdmin): ?>
                    <a href="<?= SITE_URL ?>/admin/dashboard" class="udrop-item udrop-admin">⚙️ Адмін-панель</a>
                    <div class="udrop-divider"></div>
                    <a href="<?= SITE_URL ?>/admin/logout"    class="udrop-item udrop-logout">🚪 Вийти</a>
                    <?php else: ?>
                    <a href="<?= SITE_URL ?>/profile"  class="udrop-item">👤 Мій профіль</a>
                    <a href="<?= SITE_URL ?>/wishlist"  class="udrop-item">❤️ Обране</a>
                    <a href="<?= SITE_URL ?>/profile"  class="udrop-item">🛒 Замовлення</a>
                    <div class="udrop-divider"></div>
                    <a href="<?= SITE_URL ?>/logout"   class="udrop-item udrop-logout">🚪 Вийти</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php else: ?>
            <a href="<?= SITE_URL ?>/login"    class="btn btn-outline btn-sm">Увійти</a>
            <a href="<?= SITE_URL ?>/register" class="btn btn-primary btn-sm">Реєстрація</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="site-main">
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?= SITE_URL ?>/" class="logo">
                    <span class="logo-icon">📚</span><span>КнигаКрай</span>
                </a>
                <p>Найкращий вибір художньої літератури українських та зарубіжних авторів.</p>
            </div>
            <div class="footer-nav">
                <h4>Каталог</h4>
                <a href="<?= SITE_URL ?>/catalog">Всі книги</a>
                <a href="<?= SITE_URL ?>/catalog?category=1">Романи</a>
                <a href="<?= SITE_URL ?>/catalog?category=2">Детективи</a>
                <a href="<?= SITE_URL ?>/catalog?category=3">Фантастика</a>
            </div>
            <div class="footer-nav">
                <h4>Сайт</h4>
                <a href="<?= SITE_URL ?>/news">Новини</a>
                <a href="<?= SITE_URL ?>/gallery">Галерея</a>
                <a href="<?= SITE_URL ?>/page/about">Про нас</a>
                <a href="<?= SITE_URL ?>/page/delivery">Доставка</a>
            </div>
            <div class="footer-contacts">
                <h4>Контакти</h4>
                <p>📍 м. Київ, вул. Книжкова, 1</p>
                <p>📞 +380 44 123 45 67</p>
                <p>✉️ info@knyghakray.ua</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> КнигаКрай. Усі права захищено.</p>
        </div>
    </div>
</footer>

<script src="<?= SITE_URL ?>/js/main.js"></script>
</body>
</html>