<?php
/**
 * Базовий контролер (патерн MVC)
 */
abstract class BaseController {

    protected function render(string $view, array $data = [], bool $isAdmin = false): void {
        extract($data);
        $layoutDir = $isAdmin ? 'admin' : 'public';
        $layoutFile = __DIR__ . "/../views/layouts/{$layoutDir}.php";
        $viewFile   = __DIR__ . "/../views/{$view}.php";

        if (!file_exists($viewFile)) {
            http_response_code(404);
            die("<h1>View not found: {$view}</h1>");
        }
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layoutFile;
    }

    protected function json(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $url): void {
        header("Location: {$url}");
        exit;
    }

    protected function requireAuth(): void {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect(SITE_URL . '/login');
        }
    }

    protected function sanitize(string $input): string {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    protected function post(string $key, mixed $default = ''): mixed {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    protected function get(string $key, mixed $default = ''): mixed {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    protected function isPost(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function isAjax(): bool {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    protected function paginate(int $total, int $perPage, int $current): array {
        $totalPages = (int)ceil($total / $perPage);
        return [
            'total'       => $total,
            'per_page'    => $perPage,
            'current'     => $current,
            'total_pages' => $totalPages,
            'offset'      => ($current - 1) * $perPage,
        ];
    }
}
