<div class="dashboard-layout">
  <?php require VIEW_PATH . '/dashboard/_sidebar.php'; ?>
  <div class="dash-content">
    <div class="flex justify-between items-center mb-4">
      <h2>Order <span style="color:var(--neon-green)">#<?= $order['id'] ?></span></h2>
      <span class="status-badge status-<?= $order['status'] ?>"><?= str_replace('_',' ',ucfirst($order['status'])) ?></span>
    </div>
    <?= Flash::renderAll() ?>

    <div style="display:grid;grid-template-columns:1fr 320px;gap:24px">
      <div>
        <?php foreach ($order['items'] as $item): ?>
          <div class="card flex gap-3 items-center mb-3">
            <div style="width:60px;height:60px;background:var(--bg-void);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.8rem">📦</div>
            <div style="flex:1">
              <div style="font-weight:700;margin-bottom:4px"><?= Str::e($item['title']) ?></div>
              <div style="font-size:0.8rem;color:var(--text-muted)">
                License: <code style="color:var(--neon-cyan)"><?= Str::e($item['license_key']) ?></code>
              </div>
              <?php if ($item['download_count'] !== null): ?>
                <div style="font-size:0.8rem;color:var(--text-muted);margin-top:4px">
                  Downloads: <?= $item['download_count'] ?><?= $item['download_limit'] ? '/'.$item['download_limit'] : '' ?>
                </div>
              <?php endif; ?>
            </div>
            <div>
              <div style="color:var(--neon-green);font-weight:700;margin-bottom:8px"><?= Str::formatMoney($item['price']) ?></div>
              <?php if ($order['status'] === 'completed' && isset($item['download_token'])): ?>
                <a href="<?= APP_URL ?>/download?token=<?= urlencode($item['download_token']) ?>"
                   class="btn btn-primary btn-sm">⬇ Download</a>
              <?php elseif ($order['status'] !== 'completed'): ?>
                <span style="font-size:0.75rem;color:var(--text-muted)">Awaiting payment</span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div>
        <div class="card">
          <h3 style="font-size:0.8rem;letter-spacing:0.12em;color:var(--neon-green);margin-bottom:16px">// ORDER DETAILS</h3>
          <div style="font-size:0.85rem">
            <div class="flex justify-between mb-2"><span style="color:var(--text-muted)">Date</span><span><?= date('M j, Y H:i', strtotime($order['created_at'])) ?></span></div>
            <div class="flex justify-between mb-2"><span style="color:var(--text-muted)">Payment</span><span class="tag tag-cyan"><?= Str::e($order['crypto_coin']) ?></span></div>
            <?php if ($order['discount'] > 0): ?>
              <div class="flex justify-between mb-2"><span style="color:var(--text-muted)">Discount</span><span style="color:var(--neon-green)">−<?= Str::formatMoney($order['discount']) ?></span></div>
            <?php endif; ?>
            <div class="flex justify-between" style="padding-top:12px;border-top:1px solid var(--border);margin-top:12px">
              <strong>Total</strong><strong style="color:var(--neon-green)"><?= Str::formatMoney($order['total']) ?></strong>
            </div>
            <?php if ($order['txid']): ?>
              <div style="margin-top:12px;word-break:break-all">
                <span style="color:var(--text-muted);font-size:0.75rem">TXID</span><br>
                <code style="font-size:0.7rem;color:var(--neon-cyan)"><?= Str::e($order['txid']) ?></code>
              </div>
            <?php endif; ?>
          </div>
          <?php if ($order['status'] === 'pending'): ?>
            <a href="<?= APP_URL ?>/payment/<?= $order['id'] ?>" class="btn btn-primary btn-block mt-3">⚡ Pay Now</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
