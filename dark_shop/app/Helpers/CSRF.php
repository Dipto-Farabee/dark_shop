<?php
/**
 * CSRF Helper — per-session token generation and validation.
 */
class CSRF {
    public static function token(): string {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    public static function field(): string {
        return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . self::token() . '">';
    }

    public static function verify(): void {
        $token = $_POST[CSRF_TOKEN_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals(self::token(), $token)) {
            http_response_code(419);
            die(json_encode(['error' => 'CSRF token mismatch.']));
        }
    }

    public static function isValid(string $token): bool {
        return hash_equals(self::token(), $token);
    }
}
