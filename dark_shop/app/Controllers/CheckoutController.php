<?php
class CheckoutController extends Controller {
    private OrderModel       $orders;
    private CouponModel      $coupons;
    private CryptoSettingModel $crypto;

    public function __construct() {
        $this->orders  = new OrderModel();
        $this->coupons = new CouponModel();
        $this->crypto  = new CryptoSettingModel();
    }

    public function index(array $p): void {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            Flash::set('info', 'Your cart is empty.');
            $this->redirect('/shop');
        }
        $items      = $this->resolveCartItems($cart);
        $coins      = $this->crypto->getEnabled();
        $couponCode = $_SESSION['coupon_code'] ?? '';
        $discount   = $_SESSION['coupon_discount'] ?? 0;
        $subtotal   = array_sum(array_column($items, 'price'));
        $total      = max(0, $subtotal - $discount);
        $this->render('shop/checkout', compact('items', 'coins', 'subtotal', 'discount', 'total', 'couponCode'), 'layouts/base');
    }

    public function process(array $p): void {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) $this->redirect('/shop');

        $coin    = strtoupper($this->input('coin'));
        $setting = $this->crypto->findByCoin($coin);
        if (!$setting) {
            Flash::set('error', 'Selected payment method is unavailable.');
            $this->redirect('/checkout');
        }

        $items    = $this->resolveCartItems($cart);
        $subtotal = array_sum(array_column($items, 'price'));
        $discount = $_SESSION['coupon_discount'] ?? 0;
        $couponCode = $_SESSION['coupon_code'] ?? '';
        $total    = max(0, $subtotal - $discount);

        // Increment coupon usage
        if ($couponCode) {
            $coupon = $this->coupons->findByCode($couponCode);
            if ($coupon) $this->coupons->incrementUsage($coupon['id']);
        }

        $orderId = $this->orders->createOrder(
            Auth::id(), $items, $total, $discount, $coin,
            $setting['wallet_address'], $couponCode
        );

        // Clear cart & coupon
        unset($_SESSION['cart'], $_SESSION['coupon_code'], $_SESSION['coupon_discount']);
        $this->redirect('/payment/' . $orderId);
    }

    public function applyCoupon(array $p): void {
        $code     = strtoupper($this->input('coupon'));
        $cart     = $_SESSION['cart'] ?? [];
        $items    = $this->resolveCartItems($cart);
        $subtotal = array_sum(array_column($items, 'price'));
        $result   = $this->coupons->apply($code, $subtotal);
        if ($result['valid']) {
            $_SESSION['coupon_code']     = $code;
            $_SESSION['coupon_discount'] = $result['discount'];
            Flash::set('success', 'Coupon applied! Discount: ' . Str::formatMoney($result['discount']));
        } else {
            Flash::set('error', $result['message']);
        }
        $this->redirect('/checkout');
    }

    public function payment(array $params): void {
        $orderId = (int)$params['id'];
        $order   = $this->orders->getOrderWithItems($orderId);
        if (!$order || $order['user_id'] !== Auth::id()) $this->abort(403);
        $this->render('shop/payment', compact('order'), 'layouts/base');
    }

    public function manualConfirm(array $params): void {
        $orderId = (int)$params['id'];
        $order   = $this->orders->find($orderId);
        if (!$order || $order['user_id'] !== Auth::id()) $this->abort(403);
        if ($order['status'] === 'completed') {
            Flash::set('info', 'Order already confirmed.');
            $this->redirect('/dashboard/orders');
        }
        $txid = $this->input('txid', '');
        DB::execute('UPDATE orders SET txid = ?, status = "pending_verification" WHERE id = ?', [$txid, $orderId]);
        DB::insert('INSERT INTO notifications (user_id, title, message, created_at) VALUES (1, ?, ?, NOW())',
            ['Payment Submitted', "Order #{$orderId} has submitted TXID for verification."]);
        Flash::set('success', 'Payment submitted! Admin will verify and confirm your order shortly.');
        $this->redirect('/dashboard/orders');
    }

    private function resolveCartItems(array $cart): array {
        $items = [];
        foreach ($cart as $productId => $qty) {
            $product = DB::queryOne('SELECT * FROM products WHERE id = ? AND status = "active"', [$productId]);
            if ($product) {
                $items[] = [
                    'product_id'    => $product['id'],
                    'title'         => $product['title'],
                    'preview_image' => $product['preview_image'],
                    'price'         => $product['sale_price'] ?: $product['price'],
                    'qty'           => $qty,
                ];
            }
        }
        return $items;
    }
}
