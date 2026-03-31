<div class="dashboard-layout">
  <?php require VIEW_PATH . '/dashboard/_sidebar.php'; ?>
  <div class="dash-content">
    <h2 style="margin-bottom:24px">Wallet & <span style="color:var(--neon-green)">Transactions</span></h2>
    <div class="stat-card green" style="max-width:300px;margin-bottom:32px">
      <div class="stat-icon">💎</div>
      <div class="stat-value"><?= Str::formatMoney($user['wallet_balance']) ?></div>
      <div class="stat-label">Available Balance</div>
    </div>
    <div class="card" style="padding:0;overflow:hidden">
      <div style="padding:14px 20px;border-bottom:1px solid var(--border)">
        <h3 style="font-size:0.8rem;letter-spacing:0.12em;color:var(--text-secondary)">// TRANSACTION HISTORY</h3>
      </div>
      <?php if (empty($transactions)): ?>
        <div style="padding:40px;text-align:center;color:var(--text-muted)">No transactions yet.</div>
      <?php else: ?>
        <div class="table-wrap" style="border:none">
          <table>
            <thead><tr><th>Date</th><th>Type</th><th>Note</th><th>Amount</th></tr></thead>
            <tbody>
              <?php foreach ($transactions as $tx): ?>
                <tr>
                  <td><?= date('M j, Y', strtotime($tx['created_at'])) ?></td>
                  <td><span class="tag <?= $tx['amount']>0?'tag-green':'tag-default' ?>"><?= ucfirst($tx['type']) ?></span></td>
                  <td><?= Str::e($tx['note'] ?? '-') ?></td>
                  <td style="color:<?= $tx['amount']>0?'var(--neon-green)':'var(--error)' ?>;font-weight:700">
                    <?= ($tx['amount']>0?'+':'') . Str::formatMoney($tx['amount']) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
