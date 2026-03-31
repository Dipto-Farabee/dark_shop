<?php
class DashboardController extends Controller {
    public function index(array $p): void {
        $user         = Auth::user();
        $orderModel   = new OrderModel();
        $orders       = $orderModel->getUserOrders(Auth::id());
        $recentOrders = array_slice($orders, 0, 5);
        $totalSpent   = array_sum(array_column(
            array_filter($orders, fn($o) => $o['status'] === 'completed'), 'total'));
        $downloads    = (new UserModel())->getDownloadHistory(Auth::id());
        $notifications = DB::query('SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC LIMIT 5', [Auth::id()]);
        $this->render('dashboard/index', compact('user','recentOrders','totalSpent','downloads','notifications'), 'layouts/base');
    }

    public function orders(array $p): void {
        $orders = (new OrderModel())->getUserOrders(Auth::id());
        $this->render('dashboard/orders', compact('orders'), 'layouts/base');
    }

    public function orderDetail(array $params): void {
        $order = (new OrderModel())->getOrderWithItems((int)$params['id']);
        if (!$order || $order['user_id'] !== Auth::id()) $this->abort(403);
        foreach ($order['items'] as &$item) {
            if ($order['status'] === 'completed') {
                $item['download_token'] = FileHandler::generateDownloadToken($item['id'], Auth::id());
            }
        }
        $this->render('dashboard/order_detail', compact('order'), 'layouts/base');
    }

    public function downloads(array $p): void {
        $downloads = (new UserModel())->getDownloadHistory(Auth::id());
        foreach ($downloads as &$dl) {
            $dl['token'] = FileHandler::generateDownloadToken($dl['order_item_id'], Auth::id());
        }
        $this->render('dashboard/downloads', compact('downloads'), 'layouts/base');
    }

    public function wallet(array $p): void {
        $user         = Auth::user();
        $transactions = (new UserModel())->getTransactions(Auth::id());
        $this->render('dashboard/wallet', compact('user', 'transactions'), 'layouts/base');
    }

    public function profile(array $p): void {
        $user = Auth::user();
        $this->render('dashboard/profile', compact('user'), 'layouts/base');
    }

    public function updateProfile(array $p): void {
        $name    = $this->input('name');
        $current = $this->input('current_password');
        $newPass = $this->input('new_password');
        $user    = Auth::user();
        $update  = ['name' => $name];
        if ($newPass) {
            if (!password_verify($current, $user['password'])) {
                Flash::set('error', 'Current password is incorrect.');
                $this->redirect('/dashboard/profile');
            }
            if (strlen($newPass) < 8) {
                Flash::set('error', 'New password must be at least 8 characters.');
                $this->redirect('/dashboard/profile');
            }
            $update['password'] = password_hash($newPass, PASSWORD_BCRYPT, ['cost' => 12]);
        }
        (new UserModel())->update(Auth::id(), $update);
        Flash::set('success', 'Profile updated successfully.');
        $this->redirect('/dashboard/profile');
    }

    public function notifications(array $p): void {
        DB::execute('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [Auth::id()]);
        $notifications = DB::query('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50', [Auth::id()]);
        $this->render('dashboard/notifications', compact('notifications'), 'layouts/base');
    }
}
