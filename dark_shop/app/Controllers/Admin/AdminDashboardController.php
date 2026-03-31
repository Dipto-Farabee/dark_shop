<?php
class AdminDashboardController extends Controller {
    public function index(array $p): void {
        $totalRevenue = DB::queryOne('SELECT COALESCE(SUM(total),0) as v FROM orders WHERE status="completed"')['v'];
        $totalOrders  = DB::queryOne('SELECT COUNT(*) as v FROM orders')['v'];
        $totalUsers   = DB::queryOne('SELECT COUNT(*) as v FROM users WHERE role="user"')['v'];
        $totalProducts= DB::queryOne('SELECT COUNT(*) as v FROM products WHERE status="active"')['v'];
        $recentOrders = DB::query('
            SELECT o.*, u.name as user_name, u.email as user_email
            FROM orders o LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC LIMIT 10
        ');
        $recentUsers  = DB::query('SELECT * FROM users ORDER BY created_at DESC LIMIT 5');
        $pendingOrders= DB::queryOne('SELECT COUNT(*) as v FROM orders WHERE status IN ("pending","pending_verification")')['v'];
        // Revenue last 7 days for chart
        $chartData = DB::query('
            SELECT DATE(created_at) as day, SUM(total) as revenue
            FROM orders WHERE status="completed" AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY DATE(created_at) ORDER BY day ASC
        ');
        $this->renderAdmin('dashboard', compact('totalRevenue','totalOrders','totalUsers','totalProducts',
            'recentOrders','recentUsers','pendingOrders','chartData'));
    }
}
