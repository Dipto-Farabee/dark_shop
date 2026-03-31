<?php
/**
 * Router — Simple front-controller pattern router.
 * Supports GET/POST, dynamic segments (:param), and middleware.
 */
class Router {
    private array $routes = [];
    private array $middlewares = [];

    public function get(string $path, string $handler, array $middleware = []): void {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post(string $path, string $handler, array $middleware = []): void {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    private function addRoute(string $method, string $path, string $handler, array $middleware): void {
        $this->routes[] = [
            'method'     => $method,
            'path'       => $path,
            'handler'    => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Strip base path (e.g. /dark_shop)
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($basePath && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = '/' . trim($uri ?: '/', '/');

        // ── Maintenance Mode Check ──
        try {
            if (class_exists('SettingModel') && SettingModel::get('maintenance_mode') === '1') {
                $isAllowedUrl = str_starts_with($uri, '/admin') || str_starts_with($uri, '/login') || str_starts_with($uri, '/logout');
                if (!$isAllowedUrl && !Auth::isAdmin()) {
                    http_response_code(503);
                    require VIEW_PATH . '/errors/503.php';
                    exit;
                }
            }
        } catch (\Throwable $e) {}

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            $pattern = preg_replace('/\/:([^\/]+)/', '/(?P<$1>[^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                // Filter named captures
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);

                // Run middleware
                foreach ($route['middleware'] as $mw) {
                    $this->runMiddleware($mw);
                }

                // Dispatch controller@method
                [$controllerName, $action] = explode('@', $route['handler']);
                $controller = new $controllerName();
                $controller->$action($params);
                return;
            }
        }

        // 404
        http_response_code(404);
        if (file_exists(VIEW_PATH . '/errors/404.php')) {
            require VIEW_PATH . '/errors/404.php';
        } else {
            echo '<h1 style="color:#00ff88;font-family:monospace;text-align:center;margin-top:15vh">404 — Not Found</h1>';
        }
    }

    private function runMiddleware(string $name): void {
        $map = [
            'auth'       => fn() => Auth::requireLogin(),
            'guest'      => fn() => Auth::requireGuest(),
            'admin'      => fn() => Auth::requireAdmin(),
            'csrf'       => fn() => CSRF::verify(),
        ];
        if (isset($map[$name])) {
            ($map[$name])();
        }
    }
}
