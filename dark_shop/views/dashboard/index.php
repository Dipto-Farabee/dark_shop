<?php $pageTitle = 'Dashboard'; ?>
<div class="dashboard-layout">
  <?php require VIEW_PATH . '/dashboard/_sidebar.php'; ?>
  <div class="dash-content">
    <h2 style="margin-bottom:24px">Welcome back, <span style="color:var(--neon-green)"><?= Str::e($user['name']) ?></span></h2>

    <!-- Stats -->
    <div class="grid-4" style="margin-bottom:32px">
      <div class="stat-card green">
        <div class="stat-icon">💰</div>
        <div class="stat-value"><?= Str::formatMoney($totalSpent) ?></div>
        <div class="stat-label">Total Spent</div>
      </div>
      <div class="stat-card purple">
        <div class="stat-icon">📦</div>
        <div class="stat-value"><?= count($recentOrders) ?></div>
        <div class="stat-label">Orders</div>
      </div>
      <div class="stat-card cyan">
        <div class="stat-icon">⬇</div>
        <div class="stat-value"><?= count($downloads) ?></div>
        <div class="stat-label">Downloads</div>
      </div>
      <div class="stat-card" style="background:var(--bg-card);border-color:var(--border)">
        <div class="stat-icon">💎</div>
        <div class="stat-value"><?= Str::formatMoney($user['wallet_balance']) ?></div>
        <div class="stat-label">Wallet Balance</div>
      </div>
    </div>

    <!-- Referral -->
    <div class="card mb-4" style="border-color:#7b2fff40">
      <div class="flex justify-between items-center flex-wrap gap-2">
        <div>
          <h3 style="font-size:0.85rem;margin-bottom:4px">🔗 Your Referral Link</h3>
          <p style="font-size:0.8rem">Earn <?= REFERRAL_COMMISSION_PERCENT ?>% commission on every purchase your referrals make.</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center">
          <code style="background:var(--bg-void);padding:8px 14px;border-radius:var(--radius-sm);font-size:0.8rem;color:var(--neon-cyan)" id="refLink">
            <?= APP_URL ?>/register?ref=<?= Str::e($user['referral_code']) ?>
          </code>
          <button onclick="navigator.clipboard.writeText(document.getElementById('refLink').innerText);this.textContent='✓'" class="btn btn-outline-purple btn-sm">Copy</button>
        </div>
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="card" style="padding:0;overflow:hidden">
      <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
        <h3 style="font-size:0.8rem;letter-spacing:0.12em;color:var(--text-secondary)">// RECENT ORDERS</h3>
        <a href="<?= APP_URL ?>/dashboard/orders" class="btn btn-sm btn-outline">View All</a>
      </div>
      <?php if (empty($recentOrders)): ?>
        <div style="padding:40px;text-align:center;color:var(--text-muted)">
          <div style="font-size:2.5rem;margin-bottom:12px">🛒</div>
          <p>No orders yet. <a href="<?= APP_URL ?>/shop">Browse products →</a></p>
        </div>
      <?php else: ?>
        <div class="table-wrap" style="border:none">
          <table>
            <thead><tr><th>Order</th><th>Items</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
              <?php foreach ($recentOrders as $ord): ?>
                <tr>
                  <td><a href="<?= APP_URL ?>/dashboard/order/<?= $ord['id'] ?>">#<?= $ord['id'] ?></a></td>
                  <td><?= $ord['item_count'] ?></td>
                  <td style="color:var(--neon-green)"><?= Str::formatMoney($ord['total']) ?></td>
                  <td><span class="status-badge status-<?= $ord['status'] ?>"><?= str_replace('_',' ',ucfirst($ord['status'])) ?></span></td>
                  <td><?= date('M j, Y', strtotime($ord['created_at'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
