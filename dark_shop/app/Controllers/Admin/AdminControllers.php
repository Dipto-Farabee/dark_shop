<?php
class AdminOrderController extends Controller {
    private OrderModel $orders;

    public function __construct() {
        $this->orders = new OrderModel();
    }

    public function index(array $p): void {
        $page   = max(1, (int)$this->input('page', 1));
        $status = $this->input('status', '');
        $search = $this->input('q', '');
        $result = $this->orders->getAdminList($page, $status, $search);
        $this->renderAdmin('orders/index', compact('result', 'status', 'search'));
    }

    public function detail(array $params): void {
        $order = $this->orders->getOrderWithItems((int)$params['id']);
        if (!$order) $this->abort(404);
        $this->renderAdmin('orders/detail', compact('order'));
    }

    public function confirm(array $params): void {
        $txid = $this->input('txid', '');
        $this->orders->confirmPayment((int)$params['id'], $txid);
        Flash::set('success', 'Order #' . $params['id'] . ' confirmed. Downloads unlocked.');
        $this->redirect('/admin/orders/' . $params['id']);
    }

    public function refund(array $params): void {
        $orderId = (int)$params['id'];
        $order   = $this->orders->find($orderId);
        if (!$order) $this->abort(404);
        $note    = $this->input('note', 'Refund issued by admin');
        DB::execute('UPDATE orders SET status = "refunded" WHERE id = ?', [$orderId]);
        // Credit wallet
        (new UserModel())->adjustWallet($order['user_id'], $order['total'], 'refund', $note, $orderId);
        DB::insert('INSERT INTO notifications (user_id, title, message, created_at) VALUES (?, ?, ?, NOW())',
            [$order['user_id'], 'Refund Issued', "Order #{$orderId} has been refunded to your wallet."]);
        Flash::set('success', 'Refund issued for order #' . $orderId);
        $this->redirect('/admin/orders/' . $orderId);
    }
}

class AdminUserController extends Controller {
    public function index(array $p): void {
        $page   = max(1, (int)$this->input('page', 1));
        $search = $this->input('q', '');
        $userModel = new UserModel();
        $where  = $search ? 'email LIKE ? OR name LIKE ?' : '';
        $params = $search ? ["%{$search}%", "%{$search}%"] : [];
        $result = $userModel->paginate($page, 20, $where, $params);
        $this->renderAdmin('users/index', compact('result', 'search'));
    }

    public function detail(array $params): void {
        $user   = (new UserModel())->find((int)$params['id']);
        if (!$user) $this->abort(404);
        $orders = (new OrderModel())->getUserOrders($user['id']);
        $this->renderAdmin('users/detail', compact('user', 'orders'));
    }

    public function ban(array $params): void {
        DB::execute('UPDATE users SET status = "banned" WHERE id = ?', [$params['id']]);
        Flash::set('success', 'User banned.');
        $this->redirect('/admin/users/' . $params['id']);
    }

    public function unban(array $params): void {
        DB::execute('UPDATE users SET status = "active" WHERE id = ?', [$params['id']]);
        Flash::set('success', 'User unbanned.');
        $this->redirect('/admin/users/' . $params['id']);
    }

    public function verify(array $params): void {
        DB::execute('UPDATE users SET email_verified = 1 WHERE id = ?', [$params['id']]);
        Flash::set('success', 'User email marked as verified.');
        $this->redirect('/admin/users/' . $params['id']);
    }

    public function edit(array $params): void {
        $id = (int)$params['id'];
        $name = $this->input('name');
        $email = $this->input('email');
        $role = $this->input('role');
        $wallet = (float)$this->input('wallet_balance', 0);

        if (!$name || !$email) {
            Flash::set('error', 'Name and email are required.');
            $this->redirect('/admin/users/' . $id);
        }

        if ($id === Auth::id() && $role !== 'admin') {
            Flash::set('error', 'You cannot downgrade your own admin account.');
            $this->redirect('/admin/users/' . $id);
        }

        DB::execute('UPDATE users SET name = ?, email = ?, role = ?, wallet_balance = ? WHERE id = ?', 
            [$name, $email, $role, $wallet, $id]);
        
        Flash::set('success', 'User profile updated.');
        $this->redirect('/admin/users/' . $id);
    }

    public function impersonate(array $params): void {
        $user = (new UserModel())->find((int)$params['id']);
        if (!$user) $this->abort(404);
        if ($user['id'] === Auth::id()) {
            Flash::set('error', 'You cannot impersonate yourself.');
            $this->redirect('/admin/users/' . $user['id']);
        }
        
        Auth::impersonate($user);
        Flash::set('success', 'You are now impersonating ' . $user['name']);
        $this->redirect('/dashboard');
    }

    public function leaveImpersonation(): void {
        Auth::stopImpersonating();
        Flash::set('success', 'Restored Admin session.');
        $this->redirect('/admin/users');
    }
}

class AdminCategoryController extends Controller {
    public function index(array $p): void {
        $categories = (new CategoryModel())->getAllWithCount();
        $this->renderAdmin('categories/index', compact('categories'));
    }

    public function store(array $p): void {
        $name = $this->input('name');
        if (!$name) { Flash::set('error', 'Name required.'); $this->redirect('/admin/categories'); }
        DB::insert('INSERT INTO categories (name, slug, created_at) VALUES (?, ?, NOW())', [$name, Str::slug($name)]);
        Flash::set('success', 'Category created.');
        $this->redirect('/admin/categories');
    }

    public function delete(array $params): void {
        DB::execute('DELETE FROM categories WHERE id = ?', [$params['id']]);
        Flash::set('success', 'Category deleted.');
        $this->redirect('/admin/categories');
    }
}

class AdminCouponController extends Controller {
    public function index(array $p): void {
        $coupons = (new CouponModel())->all('id', 'DESC');
        $this->renderAdmin('coupons/index', compact('coupons'));
    }

    public function store(array $p): void {
        $data = [
            'code'      => strtoupper($this->input('code')),
            'type'      => $this->input('type', 'percent'),
            'value'     => (float)$this->input('value'),
            'min_order' => (float)($this->input('min_order') ?: 0),
            'max_uses'  => (int)($this->input('max_uses') ?: 0),
            'expires_at'=> $this->input('expires_at') ?: null,
            'status'    => 'active',
            'used_count'=> 0,
        ];
        DB::insert('INSERT INTO coupons (code,type,value,min_order,max_uses,expires_at,status,used_count) VALUES (?,?,?,?,?,?,?,?)',
            array_values($data));
        Flash::set('success', 'Coupon created.');
        $this->redirect('/admin/coupons');
    }

    public function delete(array $params): void {
        DB::execute('DELETE FROM coupons WHERE id = ?', [$params['id']]);
        Flash::set('success', 'Coupon deleted.');
        $this->redirect('/admin/coupons');
    }
}

class AdminSettingController extends Controller {
    public function index(array $p): void {
        $settings = SettingModel::getAll();
        $this->renderAdmin('settings/index', compact('settings'));
    }

    public function update(array $p): void {
        $allowed = ['site_name','site_tagline','site_logo','site_email','mail_host','mail_port','mail_username','mail_password','mail_encryption'];
        foreach ($allowed as $key) {
            if (isset($_POST[$key])) SettingModel::set($key, $this->input($key));
        }
        
        // Checkboxes (unchecked = missing from $_POST)
        SettingModel::set('maintenance_mode', isset($_POST['maintenance_mode']) ? '1' : '0');
        SettingModel::set('require_email_verification', isset($_POST['require_email_verification']) ? '1' : '0');

        Flash::set('success', 'Settings saved.');
        $this->redirect('/admin/settings');
    }

    public function payments(array $p): void {
        $coins = (new CryptoSettingModel())->all('coin', 'ASC');
        $this->renderAdmin('settings/payments', compact('coins'));
    }

    public function updatePayments(array $p): void {
        $coins = DB::query('SELECT * FROM crypto_settings');
        foreach ($coins as $coin) {
            $key = strtolower($coin['coin']);
            DB::execute('UPDATE crypto_settings SET wallet_address = ?, enabled = ? WHERE id = ?', [
                $this->input("{$key}_address", $coin['wallet_address']),
                isset($_POST["{$key}_enabled"]) ? 1 : 0,
                $coin['id'],
            ]);
        }
        Flash::set('success', 'Payment settings updated.');
        $this->redirect('/admin/settings/payments');
    }
}

class AdminNotificationController extends Controller {
    public function index(array $p): void {
        $this->renderAdmin('notifications/index', []);
    }

    public function broadcast(array $p): void {
        $title   = $this->input('title');
        $message = $this->input('message');
        if (!$title || !$message) { Flash::set('error', 'Title and message required.'); $this->redirect('/admin/notifications'); }
        (new NotificationModel())->broadcast($title, $message);
        Flash::set('success', 'Notification sent to all users.');
        $this->redirect('/admin/notifications');
    }
}
