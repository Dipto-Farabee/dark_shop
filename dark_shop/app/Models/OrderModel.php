<?php
class OrderModel extends Model {
    protected string $table = 'orders';

    public function createOrder(int $userId, array $items, float $total, float $discount, string $coin, string $address, string $couponCode = ''): int|string {
        DB::beginTransaction();
        try {
            $orderId = DB::insert('
                INSERT INTO orders (user_id, total, discount, coupon_code, status, payment_method, crypto_coin, payment_address, created_at)
                VALUES (?, ?, ?, ?, "pending", "crypto", ?, ?, NOW())
            ', [$userId, $total, $discount, $couponCode, $coin, $address]);

            foreach ($items as $item) {
                $licenseKey = strtoupper(Str::randomToken(20));
                $orderItemId = DB::insert('
                    INSERT INTO order_items (order_id, product_id, price, license_key) VALUES (?, ?, ?, ?)
                ', [$orderId, $item['product_id'], $item['price'], $licenseKey]);

                // Pre-create download record
                $product = DB::queryOne('SELECT * FROM products WHERE id = ?', [$item['product_id']]);
                $expiresAt = $product['expiry_days']
                    ? date('Y-m-d H:i:s', strtotime('+' . $product['expiry_days'] . ' days'))
                    : null;
                DB::insert('
                    INSERT INTO downloads (order_item_id, user_id, download_count, expires_at) VALUES (?, ?, 0, ?)
                ', [$orderItemId, $userId, $expiresAt]);
            }
            DB::commit();
            return $orderId;
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function confirmPayment(int $orderId, string $txid = ''): bool {
        $order = $this->find($orderId);
        if (!$order || $order['status'] === 'completed') return false;

        DB::execute('UPDATE orders SET status = "completed", txid = ?, paid_at = NOW() WHERE id = ?', [$txid, $orderId]);

        // Handle referral commission
        $user = DB::queryOne('SELECT * FROM users WHERE id = ?', [$order['user_id']]);
        if ($user && $user['referred_by']) {
            $commission = round($order['total'] * (REFERRAL_COMMISSION_PERCENT / 100), 2);
            $userModel = new UserModel();
            $userModel->adjustWallet($user['referred_by'], $commission, 'referral',
                'Referral commission for order #' . $orderId, $orderId);
        }

        // Notify user
        $userEmail = DB::queryOne('SELECT email FROM users WHERE id = ?', [$order['user_id']]);
        if ($userEmail) Mailer::sendOrderConfirmation($userEmail['email'], $order);

        // In-app notification
        DB::insert('INSERT INTO notifications (user_id, title, message, created_at) VALUES (?, ?, ?, NOW())',
            [$order['user_id'], 'Payment Confirmed!', 'Order #' . $orderId . ' has been confirmed. Your downloads are ready.']);

        return true;
    }

    public function getUserOrders(int $userId): array {
        return DB::query('
            SELECT o.*, COUNT(oi.id) as item_count
            FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE o.user_id = ? GROUP BY o.id ORDER BY o.created_at DESC
        ', [$userId]);
    }

    public function getOrderWithItems(int $orderId): ?array {
        $order = $this->find($orderId);
        if (!$order) return null;
        $order['items'] = DB::query('
            SELECT oi.*, p.title, p.preview_image, p.file_path, p.download_limit,
                   d.id as download_id, d.download_count, d.expires_at
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            LEFT JOIN downloads d ON d.order_item_id = oi.id
            WHERE oi.order_id = ?
        ', [$orderId]);
        return $order;
    }

    public function getAdminList(int $page = 1, string $status = '', string $search = ''): array {
        $where  = ['1=1'];
        $params = [];
        if ($status) { $where[] = 'o.status = ?'; $params[] = $status; }
        if ($search) { $where[] = '(o.id = ? OR u.email LIKE ?)'; $params[] = $search; $params[] = "%{$search}%"; }
        $whereStr = implode(' AND ', $where);
        $perPage = 20;
        $offset  = ($page - 1) * $perPage;
        $total   = DB::queryOne("SELECT COUNT(*) as cnt FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE {$whereStr}", $params)['cnt'] ?? 0;
        $rows    = DB::query("
            SELECT o.*, u.name as user_name, u.email as user_email, COUNT(oi.id) as item_count
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE {$whereStr} GROUP BY o.id ORDER BY o.created_at DESC LIMIT {$perPage} OFFSET {$offset}
        ", $params);
        return ['data' => $rows, 'total' => (int)$total, 'per_page' => $perPage, 'current_page' => $page, 'last_page' => (int)ceil($total / $perPage)];
    }
}
