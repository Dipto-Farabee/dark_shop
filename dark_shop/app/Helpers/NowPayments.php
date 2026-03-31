<?php
/**
 * NOWPayments API Integration
 * Real crypto payment processing via NOWPayments.io
 * API Key is stored in site_settings and configured via admin panel.
 */
class NowPayments {
    private string $apiKey;
    private string $baseUrl = 'https://api.nowpayments.io/v1';
    private string $ipnSecret;

    public function __construct() {
        $this->apiKey   = SettingModel::get('nowpayments_api_key', '');
        $this->ipnSecret= SettingModel::get('nowpayments_ipn_secret', '');
    }

    /** Create a NOWPayments payment invoice */
    public function createPayment(array $orderData): array|false {
        $payload = [
            'price_amount'    => $orderData['total'],
            'price_currency'  => strtolower(CURRENCY_CODE ?? 'usd'),
            'pay_currency'    => strtolower($orderData['coin']),
            'order_id'        => (string)$orderData['order_id'],
            'order_description'=> 'Order #' . $orderData['order_id'] . ' — ' . APP_NAME,
            'ipn_callback_url' => APP_URL . '/api/payment/webhook',
            'success_url'      => APP_URL . '/dashboard/orders',
            'cancel_url'       => APP_URL . '/payment/' . $orderData['order_id'],
        ];
        return $this->post('/payment', $payload);
    }

    /** Get payment status by NOWPayments payment_id */
    public function getPaymentStatus(string $paymentId): array|false {
        return $this->get('/payment/' . $paymentId);
    }

    /** Get list of available currencies */
    public function getCurrencies(): array {
        $res = $this->get('/currencies');
        return $res['currencies'] ?? [];
    }

    /** Get minimum payment amount for a coin */
    public function getMinAmount(string $coin): float {
        $res = $this->get('/min-amount?currency_from=' . strtolower($coin) . '&currency_to=usd');
        return (float)($res['min_amount'] ?? 0);
    }

    /** Get estimated price in crypto */
    public function getEstimate(float $amount, string $coin): float {
        $res = $this->get('/estimate?amount=' . $amount . '&currency_from=usd&currency_to=' . strtolower($coin));
        return (float)($res['estimated_amount'] ?? 0);
    }

    /** Verify IPN webhook signature */
    public function verifyWebhook(string $rawBody, string $signature): bool {
        if (!$this->ipnSecret) return false;
        $expected = hash_hmac('sha512', $rawBody, $this->ipnSecret);
        return hash_equals($expected, $signature);
    }

    /** Process an incoming IPN webhook */
    public function processWebhook(array $data): bool {
        $orderId   = (int)($data['order_id'] ?? 0);
        $paymentId = $data['payment_id'] ?? '';
        $status    = $data['payment_status'] ?? '';

        if (!$orderId) return false;

        $order = DB::queryOne('SELECT * FROM orders WHERE id = ?', [$orderId]);
        if (!$order) return false;

        // Save nowpayments_id for reference
        DB::execute('UPDATE orders SET txid = ? WHERE id = ?', [$paymentId, $orderId]);

        if (in_array($status, ['finished', 'confirmed', 'partially_paid'], true)) {
            $orderModel = new OrderModel();
            $orderModel->confirmPayment($orderId, $paymentId);
            return true;
        }

        if ($status === 'failed' || $status === 'expired') {
            DB::execute('UPDATE orders SET status = "cancelled" WHERE id = ?', [$orderId]);
            return true;
        }

        return true;
    }

    // ── HTTP helpers ───────────────────────────────────────────

    private function get(string $endpoint): array|false {
        return $this->request('GET', $endpoint);
    }

    private function post(string $endpoint, array $data): array|false {
        return $this->request('POST', $endpoint, $data);
    }

    private function request(string $method, string $endpoint, array $data = []): array|false {
        if (!$this->apiKey) return false;

        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTPHEADER     => [
                'x-api-key: ' . $this->apiKey,
                'Content-Type: application/json',
            ],
        ]);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $httpCode >= 500) return false;

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : false;
    }

    /** Check if API key is configured */
    public function isConfigured(): bool {
        return !empty($this->apiKey);
    }
}
