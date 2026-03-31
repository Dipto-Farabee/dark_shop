<?php
/**
 * Dark Shop — Front Controller
 * All HTTP requests flow through this file.
 */
ini_set('display_errors', 1);
error_reporting(E_ALL);

define('ROOT_PATH', __DIR__);
define('APP_PATH',  ROOT_PATH . '/app');
define('VIEW_PATH', ROOT_PATH . '/views');
define('CONFIG_PATH', ROOT_PATH . '/config');

// ── Autoloader ───────────────────────────────────────────────────────────────
spl_autoload_register(function ($class) {
    $paths = [
        APP_PATH . '/Core/',
        APP_PATH . '/Controllers/',
        APP_PATH . '/Controllers/Admin/',
        APP_PATH . '/Models/',
        APP_PATH . '/Helpers/',
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// ── Pre-load grouped classes ──────────────────────────────────────────────────
if (file_exists(APP_PATH . '/Models/Models.php')) {
    require_once APP_PATH . '/Models/Models.php';
}
if (file_exists(APP_PATH . '/Controllers/Admin/AdminControllers.php')) {
    require_once APP_PATH . '/Controllers/Admin/AdminControllers.php';
}

// ── Installer redirect ────────────────────────────────────────────────────────
if (!file_exists(CONFIG_PATH . '/config.php') && !file_exists(ROOT_PATH . '/install/installed.lock')) {
    // Not installed yet — redirect to installer
    $uri = strtok($_SERVER['REQUEST_URI'], '?');
    if (strpos($uri, '/install') === false) {
        header('Location: /dark_shop/install/');
        exit;
    }
}

// ── Load config ───────────────────────────────────────────────────────────────
if (file_exists(CONFIG_PATH . '/config.php')) {
    require_once CONFIG_PATH . '/config.php';
}

// ── Session ───────────────────────────────────────────────────────────────────
session_name('dark_shop_session');
session_start();

// ── Error reporting ───────────────────────────────────────────────────────────
if (defined('APP_DEBUG') && APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ── Route ─────────────────────────────────────────────────────────────────────
$router = new Router();
require_once ROOT_PATH . '/app/routes.php';
$router->dispatch();
