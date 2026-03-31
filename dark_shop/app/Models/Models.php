<?php
class CategoryModel extends Model {
    protected string $table = 'categories';

    public function getAllWithCount(): array {
        return DB::query('
            SELECT c.*, COUNT(p.id) as product_count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id AND p.status = "active"
            GROUP BY c.id ORDER BY c.name ASC
        ');
    }

    public function findBySlug(string $slug): ?array {
        return $this->whereOne('slug', $slug);
    }
}

class TagModel extends Model {
    protected string $table = 'tags';

    public function findOrCreate(string $name): int {
        $existing = $this->whereOne('name', $name);
        if ($existing) return $existing['id'];
        return (int)$this->create(['name' => $name, 'slug' => Str::slug($name)]);
    }
}

class CouponModel extends Model {
    protected string $table = 'coupons';

    public function findByCode(string $code): ?array {
        return DB::queryOne('
            SELECT * FROM coupons
            WHERE code = ? AND status = "active"
            AND (expires_at IS NULL OR expires_at > NOW())
            AND (max_uses = 0 OR used_count < max_uses)
            LIMIT 1
        ', [strtoupper($code)]);
    }

    public function apply(string $code, float $subtotal): array {
        $coupon = $this->findByCode($code);
        if (!$coupon) return ['valid' => false, 'message' => 'Invalid or expired coupon.', 'discount' => 0];
        if ($subtotal < $coupon['min_order']) {
            return ['valid' => false, 'message' => 'Minimum order of ' . Str::formatMoney($coupon['min_order']) . ' required.', 'discount' => 0];
        }
        $discount = $coupon['type'] === 'percent'
            ? round($subtotal * ($coupon['value'] / 100), 2)
            : min($coupon['value'], $subtotal);
        return ['valid' => true, 'discount' => $discount, 'coupon' => $coupon];
    }

    public function incrementUsage(int $couponId): void {
        DB::execute('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?', [$couponId]);
    }
}

class SettingModel extends Model {
    protected string $table = 'site_settings';
    protected string $primaryKey = 'key';

    private static array $cache = [];

    public static function get(string $key, mixed $default = null): mixed {
        if (!isset(self::$cache[$key])) {
            $row = DB::queryOne('SELECT value FROM site_settings WHERE `key` = ?', [$key]);
            self::$cache[$key] = $row ? $row['value'] : null;
        }
        return self::$cache[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void {
        DB::execute('INSERT INTO site_settings (`key`, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = ?',
            [$key, $value, $value]);
        self::$cache[$key] = $value;
    }

    public static function setMany(array $data): void {
        foreach ($data as $key => $value) self::set($key, $value);
    }

    public static function getAll(): array {
        $rows = DB::query('SELECT * FROM site_settings');
        $result = [];
        foreach ($rows as $row) $result[$row['key']] = $row['value'];
        return $result;
    }
}

class CryptoSettingModel extends Model {
    protected string $table = 'crypto_settings';

    public function getEnabled(): array {
        return DB::query('SELECT * FROM crypto_settings WHERE enabled = 1');
    }

    public function findByCoin(string $coin): ?array {
        return $this->whereOne('coin', strtoupper($coin));
    }
}

class NotificationModel extends Model {
    protected string $table = 'notifications';

    public function getUserNotifications(int $userId, bool $unreadOnly = false): array {
        $sql = 'SELECT * FROM notifications WHERE user_id = ?';
        if ($unreadOnly) $sql .= ' AND is_read = 0';
        $sql .= ' ORDER BY created_at DESC LIMIT 50';
        return DB::query($sql, [$userId]);
    }

    public function markAllRead(int $userId): void {
        DB::execute('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [$userId]);
    }

    public function broadcast(string $title, string $message): void {
        $users = DB::query('SELECT id FROM users WHERE status = "active"');
        foreach ($users as $user) {
            DB::insert('INSERT INTO notifications (user_id, title, message, created_at) VALUES (?, ?, ?, NOW())',
                [$user['id'], $title, $message]);
        }
    }
}
