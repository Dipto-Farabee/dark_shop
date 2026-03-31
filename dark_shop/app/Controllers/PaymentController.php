<?php
/**
 * Payment API Controller — NOWPayments webhook + status polling.
 */
class PaymentController extends Controller {

    /** NOWPayments IPN Webhook — POST /api/payment/webhook */
    public function webhook(array $p): void {
        $rawBody  = file_get_contents('php://input');
        $signature= $_SERVER['HTTP_X_NOWPAYMENTS_SIG'] ?? '';

        $nowpay = new NowPayments();

        if (!$nowpay->verifyWebhook($rawBody, $signature)) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid signature']);
            exit;
        }

        $data = json_decode($rawBody, true);
        if (!$data) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid payload']);
            exit;
        }

        $nowpay->processWebhook($data);
        http_response_code(200);
        echo json_encode(['status' => 'ok']);
        exit;
    }

    /** Status poll — GET /api/payment/status/:id */
    public function status(array $params): void {
        $orderId = (int)$params['id'];
        $order   = DB::queryOne('SELECT id, status FROM orders WHERE id = ?', [$orderId]);

        if (!$order) { $this->json(['error' => 'Not found'], 404); }

        // Only allow owner or admin
        if (!Auth::isAdmin() && Auth::id() !== (int)DB::queryOne('SELECT user_id FROM orders WHERE id = ?', [$orderId])['user_id']) {
            $this->json(['error' => 'Forbidden'], 403);
        }

        $this->json(['status' => $order['status']]);
    }
}
