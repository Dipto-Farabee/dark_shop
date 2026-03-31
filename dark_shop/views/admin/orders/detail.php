<?php
$pageTitle = 'Order #' . $order['id'];
$bm = ['pending'=>'warning','pending_verification'=>'info','completed'=>'success','refunded'=>'purple','cancelled'=>'danger'];
?>
<div class="flex justify-between items-center mb-4">
  <div class="page-title">Order #<?= $order['id'] ?></div>
  <span class="badge badge-<?= $bm[$order['status']]??'warning' ?>" style="font-size:0.8rem;padding:7px 16px"><?= str_replace('_',' ',ucfirst($order['status'])) ?></span>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px">
  <!-- Items -->
  <div>
    <div class="admin-table-card mb-4">
      <div class="admin-table-header"><span class="admin-table-title">// ORDER ITEMS</span></div>
      <table>
        <thead><tr><th>Product</th><th>Price</th><th>License Key</th><th>Downloads</th></tr></thead>
        <tbody>
          <?php foreach ($order['items'] as $item): ?>
            <tr>
              <td><?= Str::e($item['title']) ?></td>
              <td>$<?= number_format($item['price'],2) ?></td>
              <td><code style="font-size:0.75rem;color:var(--neon-cyan)"><?= Str::e($item['license_key']) ?></code></td>
              <td><?= $item['download_count'] ?><?= $item['download_limit']?'/'.$item['download_limit']:'' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Confirm payment -->
    <?php if (in_array($order['status'], ['pending','pending_verification'])): ?>
      <div class="admin-form-card" style="border:1px solid #00ff8830">
        <h3 style="color:var(--neon-green);font-size:0.8rem;letter-spacing:0.12em;margin-bottom:16px">// CONFIRM PAYMENT</h3>
        <form action="<?= APP_URL ?>/admin/orders/<?= $order['id'] ?>/confirm" method="POST" class="flex gap-2">
          <?= CSRF::field() ?>
          <input type="text" name="txid" class="form-control" placeholder="Transaction ID (optional)" value="<?= Str::e($order['txid']??'') ?>">
          <button type="submit" class="btn btn-primary" style="white-space:nowrap">✓ Confirm & Unlock</button>
        </form>
      </div>
    <?php endif; ?>

    <!-- Refund -->
    <?php if ($order['status'] === 'completed'): ?>
      <div class="admin-form-card mt-4" style="border:1px solid #ff2d7830">
        <h3 style="color:var(--neon-pink);font-size:0.8rem;letter-spacing:0.12em;margin-bottom:16px">// ISSUE REFUND</h3>
        <form action="<?= APP_URL ?>/admin/orders/<?= $order['id'] ?>/refund" method="POST" class="flex gap-2" onsubmit="return confirm('Refund $<?= number_format($order['total'],2) ?> to wallet?')">
          <?= CSRF::field() ?>
          <input type="text" name="note" class="form-control" placeholder="Refund reason..." value="Refund issued by admin">
          <button type="submit" class="btn btn-danger" style="white-space:nowrap">⇠ Issue Refund</button>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <!-- Order details sidebar -->
  <div>
    <div class="admin-form-card">
      <h3 style="font-size:0.8rem;letter-spacing:0.12em;color:var(--neon-green);margin-bottom:16px">// ORDER DETAILS</h3>
      <div style="font-size:0.85rem">
        <?php $rows = [
          'Customer'   => Str::e($order['user_id']),
          'Date'       => date('M j, Y H:i', strtotime($order['created_at'])),
          'Coin'       => '<span class="badge badge-info">'.Str::e($order['crypto_coin']??'-').'</span>',
          'Address'    => '<code style="font-size:0.72rem;color:var(--neon-cyan);word-break:break-all">'.Str::e($order['payment_address']??'-').'</code>',
          'TXID'       => '<code style="font-size:0.72rem;color:var(--neon-cyan);word-break:break-all">'.Str::e($order['txid']??'—').'</code>',
          'Discount'   => '$'.number_format($order['discount']??0,2),
          'Coupon'     => Str::e($order['coupon_code']??'—'),
        ];
        foreach ($rows as $k=>$v): ?>
          <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;gap:12px">
            <span style="color:var(--text-muted);white-space:nowrap"><?= $k ?></span>
            <span style="text-align:right"><?= $v ?></span>
          </div>
        <?php endforeach; ?>
        <div style="border-top:1px solid var(--border);padding-top:12px;margin-top:12px;display:flex;justify-content:space-between">
          <strong>Total</strong>
          <strong style="color:var(--neon-green);font-size:1.1rem">$<?= number_format($order['total'],2) ?></strong>
        </div>
      </div>
    </div>
  </div>
</div>
