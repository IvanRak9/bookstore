<?php
/**
 * Конфігурація бази даних
 * Інтернет-магазин художньої літератури
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'bookstore');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'КнигаКрай');

$_protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$_host     = $_SERVER['HTTP_HOST'] ?? 'localhost';

$_scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
if ($_scriptDir === '/' || $_scriptDir === '\\' || $_scriptDir === '') {
    // Virtual host: bookstore.test
    define('SITE_URL', $_protocol . '://' . $_host);
} else {
    define('SITE_URL', $_protocol . '://' . $_host . $_scriptDir);
}

define('ADMIN_URL', SITE_URL . '/admin');
define('ITEMS_PER_PAGE', 12);
define('SECRET_KEY', 'bookstore_secret_key_2024');
