<?php
/**
 * Auth Helper — session-based authentication & authorization.
 */
class Auth {
    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];
        unset($_SESSION['admin_id']);
    }

    public static function isImpersonating(): bool {
        return isset($_SESSION['admin_id']);
    }

    public static function impersonate(array $user): void {
        if (!self::isAdmin() && !self::isImpersonating()) return;
        
        $adminId = $_SESSION['admin_id'] ?? $_SESSION['user_id'];
        session_regenerate_id(true);
        $_SESSION['admin_id']  = $adminId;
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];
    }

    public static function stopImpersonating(): void {
        if (!self::isImpersonating()) return;
        $adminId = $_SESSION['admin_id'];
        $admin = DB::queryOne('SELECT * FROM users WHERE id = ?', [$adminId]);
        if ($admin) self::login($admin);
        else self::logout();
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin(): bool {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    public static function id(): ?int {
        return $_SESSION['user_id'] ?? null;
    }

    public static function user(): ?array {
        if (!self::check()) return null;
        static $cache = null;
        if ($cache === null) {
            $cache = DB::queryOne('SELECT * FROM users WHERE id = ?', [self::id()]);
        }
        return $cache;
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
    }

    public static function requireGuest(): void {
        if (self::check()) {
            header('Location: ' . APP_URL . '/dashboard');
            exit;
        }
    }

    public static function requireAdmin(): void {
        if (!self::isAdmin()) {
            http_response_code(403);
            die('Access denied.');
        }
    }

    /** Rate-limit login attempts: max 5 per 15 min per IP */
    public static function checkLoginRateLimit(): bool {
        $key = 'login_attempts_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
        $now = time();
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'reset_at' => $now + 900];
        }
        if ($now > $_SESSION[$key]['reset_at']) {
            $_SESSION[$key] = ['count' => 0, 'reset_at' => $now + 900];
        }
        $_SESSION[$key]['count']++;
        return $_SESSION[$key]['count'] <= 5;
    }

    public static function clearLoginRateLimit(): void {
        $key = 'login_attempts_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
        unset($_SESSION[$key]);
    }
}
