<?php $pageTitle = 'Coupons'; ?>
<div class="page-title">Coupons</div>
<div style="display:grid;grid-template-columns:1fr 380px;gap:24px">
  <div class="admin-table-card">
    <table>
      <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Uses</th><th>Expires</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php if (empty($coupons)): ?>
          <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">No coupons yet.</td></tr>
        <?php else: foreach ($coupons as $c): ?>
          <tr>
            <td><code style="color:var(--neon-yellow)"><?= Str::e($c['code']) ?></code></td>
            <td><?= $c['type'] ?></td>
            <td style="color:var(--neon-green)"><?= $c['type']==='percent' ? $c['value'].'%' : '$'.number_format($c['value'],2) ?></td>
            <td>$<?= number_format($c['min_order'],2) ?></td>
            <td><?= $c['used_count'] ?><?= $c['max_uses']?'/'.$c['max_uses']:'/∞' ?></td>
            <td><?= $c['expires_at'] ? date('M j, Y', strtotime($c['expires_at'])) : '—' ?></td>
            <td><span class="badge <?= $c['status']==='active'?'badge-success':'badge-danger' ?>"><?= $c['status'] ?></span></td>
            <td>
              <form method="POST" action="<?= APP_URL ?>/admin/coupons/delete/<?= $c['id'] ?>" style="display:inline" onsubmit="return confirm('Delete coupon?')">
                <?= CSRF::field() ?><button class="btn btn-sm btn-danger">Del</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <div class="admin-form-card">
    <h3 style="font-size:0.8rem;color:var(--neon-yellow);letter-spacing:0.12em;margin-bottom:16px">// NEW COUPON</h3>
    <form action="<?= APP_URL ?>/admin/coupons" method="POST">
      <?= CSRF::field() ?>
      <div class="form-group"><label>Code</label><input type="text" name="code" class="form-control" placeholder="SAVE20" required style="text-transform:uppercase"></div>
      <div class="grid-2">
        <div class="form-group">
          <label>Type</label>
          <select name="type" class="form-control"><option value="percent">Percent %</option><option value="fixed">Fixed $</option></select>
        </div>
        <div class="form-group"><label>Value</label><input type="number" name="value" class="form-control" step="0.01" min="0" required></div>
      </div>
      <div class="grid-2">
        <div class="form-group"><label>Min Order $</label><input type="number" name="min_order" class="form-control" step="0.01" value="0"></div>
        <div class="form-group"><label>Max Uses (0=∞)</label><input type="number" name="max_uses" class="form-control" value="0"></div>
      </div>
      <div class="form-group"><label>Expires At</label><input type="datetime-local" name="expires_at" class="form-control"></div>
      <button type="submit" class="btn btn-primary btn-block">＋ Create Coupon</button>
    </form>
  </div>
</div>
