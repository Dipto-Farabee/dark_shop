<?php $pageTitle = 'Dashboard'; ?>
<!-- Stats -->
<div class="admin-stats-grid">
  <div class="admin-stat">
    <div class="accent-line accent-green"></div>
    <div class="admin-stat-icon">💰</div>
    <div class="admin-stat-value">$<?= number_format($totalRevenue, 2) ?></div>
    <div class="admin-stat-label">Total Revenue</div>
  </div>
  <div class="admin-stat">
    <div class="accent-line accent-purple"></div>
    <div class="admin-stat-icon">🛒</div>
    <div class="admin-stat-value"><?= number_format($totalOrders) ?></div>
    <div class="admin-stat-label">Total Orders
      <?php if ($pendingOrders): ?><br><span style="font-size:0.7rem;color:var(--neon-yellow)"><?= $pendingOrders ?> pending</span><?php endif; ?>
    </div>
  </div>
  <div class="admin-stat">
    <div class="accent-line accent-cyan"></div>
    <div class="admin-stat-icon">👥</div>
    <div class="admin-stat-value"><?= number_format($totalUsers) ?></div>
    <div class="admin-stat-label">Registered Users</div>
  </div>
  <div class="admin-stat">
    <div class="accent-line accent-pink"></div>
    <div class="admin-stat-icon">📦</div>
    <div class="admin-stat-value"><?= number_format($totalProducts) ?></div>
    <div class="admin-stat-label">Active Products</div>
  </div>
</div>

<!-- Chart + recent users row -->
<div class="grid-2" style="margin-bottom:24px">
  <div class="chart-card">
    <div class="chart-title">// REVENUE — LAST 7 DAYS</div>
    <canvas id="revenueChart" height="200"></canvas>
  </div>
  <div class="admin-table-card">
    <div class="admin-table-header">
      <span class="admin-table-title">// NEW USERS</span>
    </div>
    <table>
      <thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead>
      <tbody>
        <?php foreach ($recentUsers as $u): ?>
          <tr>
            <td><?= Str::e($u['name']) ?></td>
            <td style="color:var(--text-muted)"><?= Str::e($u['email']) ?></td>
            <td><?= date('M j', strtotime($u['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Recent orders -->
<div class="admin-table-card">
  <div class="admin-table-header">
    <span class="admin-table-title">// RECENT ORDERS</span>
    <a href="<?= APP_URL ?>/admin/orders" class="btn btn-sm btn-outline">View All</a>
  </div>
  <table>
    <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Coin</th><th>Status</th><th>Date</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($recentOrders as $ord): ?>
        <tr>
          <td>#<?= $ord['id'] ?></td>
          <td><?= Str::e($ord['user_name'] ?? 'Guest') ?><br><span style="font-size:0.75rem;color:var(--text-muted)"><?= Str::e($ord['user_email'] ?? '') ?></span></td>
          <td style="color:var(--neon-green)">$<?= number_format($ord['total'],2) ?></td>
          <td><span class="badge badge-info"><?= Str::e($ord['crypto_coin'] ?? '-') ?></span></td>
          <td>
            <?php $badgeMap=['pending'=>'warning','pending_verification'=>'info','completed'=>'success','refunded'=>'purple','cancelled'=>'danger']; ?>
            <span class="badge badge-<?= $badgeMap[$ord['status']] ?? 'warning' ?>"><?= str_replace('_',' ',ucfirst($ord['status'])) ?></span>
          </td>
          <td><?= date('M j, Y', strtotime($ord['created_at'])) ?></td>
          <td><a href="<?= APP_URL ?>/admin/orders/<?= $ord['id'] ?>" class="btn btn-sm btn-outline">View</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const chartData = <?= json_encode($chartData) ?>;
const labels = chartData.map(r => r.day);
const values = chartData.map(r => parseFloat(r.revenue));
new Chart(document.getElementById('revenueChart'), {
  type: 'line',
  data: {
    labels,
    datasets: [{
      label: 'Revenue (USD)',
      data: values,
      borderColor: '#00ff88',
      backgroundColor: 'rgba(0,255,136,0.08)',
      borderWidth: 2,
      pointBackgroundColor: '#00ff88',
      pointRadius: 4,
      tension: 0.4,
      fill: true,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      x: { grid: { color: '#16162a' }, ticks: { color: '#777799', font: { size: 11 } } },
      y: { grid: { color: '#16162a' }, ticks: { color: '#777799', callback: v => '$'+v } }
    }
  }
});
</script>
