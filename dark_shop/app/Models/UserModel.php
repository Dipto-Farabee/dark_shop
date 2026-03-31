<?php
class UserModel extends Model {
    protected string $table = 'users';

    public function findByEmail(string $email): ?array {
        return $this->whereOne('email', $email);
    }

    public function findByReferralCode(string $code): ?array {
        return $this->whereOne('referral_code', $code);
    }

    public function register(array $data): int|string {
        $data['password']      = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        $data['referral_code'] = strtoupper(Str::randomToken(8));
        $data['role']          = 'user';
        $data['status']        = 'active';
        $data['created_at']    = date('Y-m-d H:i:s');
        return $this->create($data);
    }

    public function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }

    public function createVerificationToken(int $userId): string {
        $token = Str::randomToken(64);
        DB::execute('DELETE FROM email_verifications WHERE user_id = ?', [$userId]);
        DB::insert('INSERT INTO email_verifications (user_id, token, expires_at) VALUES (?, ?, ?)',
            [$userId, $token, date('Y-m-d H:i:s', strtotime('+24 hours'))]);
        return $token;
    }

    public function verifyEmail(string $token): bool {
        $row = DB::queryOne('SELECT * FROM email_verifications WHERE token = ? AND expires_at > NOW()', [$token]);
        if (!$row) return false;
        DB::execute('UPDATE users SET email_verified = 1 WHERE id = ?', [$row['user_id']]);
        DB::execute('DELETE FROM email_verifications WHERE id = ?', [$row['id']]);
        return true;
    }

    public function createPasswordReset(string $email): ?string {
        $user = $this->findByEmail($email);
        if (!$user) return null;
        $token = Str::randomToken(64);
        DB::execute('DELETE FROM password_resets WHERE email = ?', [$email]);
        DB::insert('INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)',
            [$email, $token, date('Y-m-d H:i:s', strtotime('+1 hour'))]);
        return $token;
    }

    public function resetPassword(string $token, string $password): bool {
        $row = DB::queryOne('SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()', [$token]);
        if (!$row) return false;
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        DB::execute('UPDATE users SET password = ? WHERE email = ?', [$hash, $row['email']]);
        DB::execute('DELETE FROM password_resets WHERE email = ?', [$row['email']]);
        return true;
    }

    public function adjustWallet(int $userId, float $amount, string $type, string $note = '', ?int $orderId = null): void {
        DB::execute('UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?', [$amount, $userId]);
        DB::insert('INSERT INTO transactions (user_id, order_id, amount, type, note, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
            [$userId, $orderId, $amount, $type, $note]);
    }

    public function getDownloadHistory(int $userId): array {
        return DB::query('
            SELECT d.*, oi.product_id, p.title, p.preview_image, o.id as order_id
            FROM downloads d
            JOIN order_items oi ON d.order_item_id = oi.id
            JOIN orders o ON oi.order_id = o.id
            JOIN products p ON oi.product_id = p.id
            WHERE d.user_id = ? ORDER BY d.last_downloaded_at DESC
        ', [$userId]);
    }

    public function getTransactions(int $userId): array {
        return DB::query('SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC', [$userId]);
    }
}
