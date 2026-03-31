<?php
/**
 * Base Controller — shared render/redirect helpers.
 */
class Controller {
    protected function render(string $view, array $data = [], ?string $layout = 'layouts/base'): void {
        extract($data);
        if ($layout) {
            $content = $this->capture($view, $data);
            require VIEW_PATH . '/' . $layout . '.php';
        } else {
            require VIEW_PATH . '/' . $view . '.php';
        }
    }

    protected function renderAdmin(string $view, array $data = []): void {
        extract($data);
        $content = $this->captureFile(ROOT_PATH . '/views/admin/' . $view . '.php', $data);
        require ROOT_PATH . '/views/admin/layout.php';
    }

    private function capture(string $view, array $data): string {
        return $this->captureFile(VIEW_PATH . '/' . $view . '.php', $data);
    }

    private function captureFile(string $filePath, array $data): string {
        extract($data);
        ob_start();
        require $filePath;
        return ob_get_clean();
    }

    protected function redirect(string $path): void {
        header('Location: ' . APP_URL . $path);
        exit;
    }

    protected function json(mixed $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function abort(int $code = 403): void {
        http_response_code($code);
        $file = VIEW_PATH . "/errors/{$code}.php";
        if (file_exists($file)) require $file;
        else echo "<h1>{$code}</h1>";
        exit;
    }

    protected function input(string $key, mixed $default = null): mixed {
        $val = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($val) ? trim($val) : $val;
    }

    protected function csrfField(): string {
        return CSRF::field();
    }
}
