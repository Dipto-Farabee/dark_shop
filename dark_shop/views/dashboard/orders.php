<div class="dashboard-layout">
  <?php require VIEW_PATH . '/dashboard/_sidebar.php'; ?>
  <div class="dash-content">
    <h2 style="margin-bottom:24px">My <span style="color:var(--neon-green)">Orders</span></h2>
    <?php if (empty($orders)): ?>
      <div style="text-align:center;padding:80px;color:var(--text-muted)">
        <div style="font-size:3rem;margin-bottom:16px">📦</div>
        <p>No orders yet. <a href="<?= APP_URL ?>/shop">Start shopping →</a></p>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Items</th><th>Total</th><th>Coin</th><th>Status</th><th>Date</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($orders as $ord): ?>
              <tr>
                <td><strong>#<?= $ord['id'] ?></strong></td>
                <td><?= $ord['item_count'] ?> item(s)</td>
                <td style="color:var(--neon-green)"><?= Str::formatMoney($ord['total']) ?></td>
                <td><span class="tag tag-cyan"><?= Str::e($ord['crypto_coin'] ?? '-') ?></span></td>
                <td><span class="status-badge status-<?= $ord['status'] ?>"><?= str_replace('_',' ',ucfirst($ord['status'])) ?></span></td>
                <td><?= date('M j, Y', strtotime($ord['created_at'])) ?></td>
                <td>
                  <a href="<?= APP_URL ?>/dashboard/order/<?= $ord['id'] ?>" class="btn btn-sm btn-outline">View</a>
                  <?php if ($ord['status'] === 'pending'): ?>
                    <a href="<?= APP_URL ?>/payment/<?= $ord['id'] ?>" class="btn btn-sm btn-purple">Pay</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
