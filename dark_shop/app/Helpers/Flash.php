<?php
/**
 * Flash Helper — one-time session messages.
 */
class Flash {
    public static function set(string $type, string $message): void {
        $_SESSION['flash'][$type] = $message;
    }

    public static function get(string $type): ?string {
        if (isset($_SESSION['flash'][$type])) {
            $msg = $_SESSION['flash'][$type];
            unset($_SESSION['flash'][$type]);
            return $msg;
        }
        return null;
    }

    public static function has(string $type): bool {
        return isset($_SESSION['flash'][$type]);
    }

    public static function renderAll(): string {
        if (empty($_SESSION['flash'])) return '';
        $html = '';
        $icons = ['success'=>'✓','error'=>'✕','warning'=>'⚠','info'=>'ℹ'];
        foreach ($_SESSION['flash'] as $type => $message) {
            $icon = $icons[$type] ?? 'ℹ';
            $html .= "<div class='flash flash-{$type}'><span class='flash-icon'>{$icon}</span>{$message}</div>";
            unset($_SESSION['flash'][$type]);
        }
        return $html;
    }
}
