<?php
/**
 * Встановлює паролі для тестових акаунтів зі schema.sql.
 *
 * Запуск (один раз після імпорту schema.sql), у корені проєкту:
 *   php database/setup.php
 *
 * Скрипт працює лише з командного рядка і змінює тільки ті акаунти,
 * у яких пароль ще не встановлено (значення SETUP_REQUIRED).
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Database.php';

$db    = Database::getInstance();
$found = false;

foreach (['admins' => 'admin', 'users' => 'customer'] as $table => $label) {
    foreach ($db->fetchAll("SELECT id, username FROM {$table} WHERE password = 'SETUP_REQUIRED'") as $row) {
        $password = bin2hex(random_bytes(6));
        $db->update($table, ['password' => password_hash($password, PASSWORD_BCRYPT)], 'id = ?', [$row['id']]);
        printf("%-9s %-10s %s\n", $label, $row['username'], $password);
        $found = true;
    }
}

echo $found
    ? "\nSave these passwords: they are not shown again.\n"
    : "All accounts already have passwords. Nothing to do.\n";
