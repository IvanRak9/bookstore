<?php
/**
 * Front Controller — точка входу (патерн MVC)
 * Інтернет-магазин художньої літератури "КнигаКрай"
 */
declare(strict_types=1);

session_start();
ob_start();

// Автозавантаження конфігурації та класів
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Database.php';
require_once __DIR__ . '/../app/models/BaseModel.php';
require_once __DIR__ . '/../app/models/BookModel.php';
require_once __DIR__ . '/../app/controllers/BaseController.php';
require_once __DIR__ . '/../app/controllers/SiteController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

// ─── Маршрутизатор ────────────────────────────────────────────────
$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri  = rtrim($uri, '/') ?: '/';

// Визначаємо базовий шлях (директорія де лежить index.php відносно кореня)
// Для bookstore.test → /
// Для localhost/bookstore/public → /bookstore/public
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($scriptDir && $scriptDir !== '/' && str_starts_with($uri, $scriptDir)) {
    $path = substr($uri, strlen($scriptDir));
} else {
    $path = $uri;
}
$path = $path ?: '/';
$segments = explode('/', ltrim($path, '/'));

$site  = new SiteController();
$admin = new AdminController();
$auth  = new AuthController();

// ─── Маршрути ─────────────────────────────────────────────────────
try {
    switch (true) {

        // ADMIN маршрути
        // /admin/login тепер редиректить на /login (єдина точка входу)
        case $path === '/admin/login':
            header('Location: ' . SITE_URL . '/login');
            exit;
        case $path === '/admin/logout':
            $admin->logout(); break;
        case $path === '/admin' || $path === '/admin/dashboard':
            $admin->dashboard(); break;
        case $path === '/admin/books':
            $admin->books(); break;
        case $path === '/admin/categories':
            $admin->categories(); break;
        case $path === '/admin/authors':
            $admin->authors(); break;
        case $path === '/admin/news':
            $admin->news(); break;
        case $path === '/admin/gallery':
            $admin->gallery(); break;
        case $path === '/admin/users':
            $admin->users(); break;
        case $path === '/admin/orders':
            $admin->orders(); break;

        // API маршрути (JSON)
        case $path === '/api/search':
            $site->apiSearch(); break;

        // PUBLIC маршрути
        case $path === '/' || $path === '':
            $site->index(); break;
        case $path === '/catalog':
            $site->catalog(); break;
        case $path === '/news':
            $site->news(); break;
        case $path === '/gallery':
            $site->gallery(); break;
        case preg_match('#^/book/([a-z0-9\-]+)$#', $path, $m):
            $site->book($m[1]); break;
        case preg_match('#^/news/([a-z0-9\-]+)$#', $path, $m):
            $site->newsItem($m[1]); break;

        // ADMIN нові маршрути
        case $path === '/admin/reviews':
            $admin->reviews(); break;
        case $path === '/admin/pages':
            $admin->pages(); break;

        // AUTH маршрути
        case $path === '/register':
            $auth->register(); break;
        case $path === '/login':
            $auth->login(); break;
        case $path === '/logout':
            $auth->logout(); break;
        case $path === '/profile':
            $auth->profile(); break;
        case $path === '/profile/edit':
            $auth->profileEdit(); break;
        case $path === '/wishlist':
            $auth->wishlist(); break;
        case $path === '/api/wishlist/toggle':
            $auth->wishlistToggle(); break;

        // КОШИК
        case $path === '/cart':
            $site->cart(); break;
        case $path === '/checkout':
            $site->checkout(); break;

        // API кошика
        case $path === '/api/cart':
            $site->apiCart(); break;

        // Статичні сторінки (про нас, контакти, доставка)
        case preg_match('#^/page/([a-z0-9\-]+)$#', $path, $m):
            $site->page($m[1]); break;

        // 404
        default:
            http_response_code(404);
            $site->render404();
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Помилка сервера</h1><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}

ob_end_flush();
