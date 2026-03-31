<?php
$nowpay     = new NowPayments();
$nowEnabled = $nowpay->isConfigured();
$cryptoCoin = $order['crypto_coin'] ?? 'BTC';
$address    = $order['payment_address'] ?? '';
$total      = $order['total'];

// If NOWPayments is active, try to get crypto estimate
$cryptoEstimate = null;
if ($nowEnabled && $total > 0) {
    $cryptoEstimate = $nowpay->getEstimate($total, $cryptoCoin);
}
?>
<div style="padding:60px 0">
  <div class="container" style="max-width:660px">
    <div class="payment-card glass">
      <!-- Header -->
      <div style="text-align:center;margin-bottom:32px">
        <div style="font-size:3rem;margin-bottom:12px">
          <?= match($cryptoCoin) {
            'BTC'  => '₿',
            'ETH'  => 'Ξ',
            'USDT' => '₮',
            'LTC'  => 'Ł',
            'XMR'  => 'ɱ',
            default=> '🪙'
          } ?>
        </div>
        <h1 style="font-size:1.3rem;margin-bottom:8px">
          Send <span style="color:var(--neon-green)"><?= Str::e($cryptoCoin) ?></span> Payment
        </h1>
        <p>Order <strong style="color:var(--neon-cyan)">#<?= $order['id'] ?></strong></p>
      </div>

      <?= Flash::renderAll() ?>

      <?php if ($order['status'] === 'completed'): ?>
        <div style="text-align:center;padding:40px;background:#00ff8810;border:1px solid #00ff8840;border-radius:var(--radius-md)">
          <div style="font-size:3rem;margin-bottom:16px">✅</div>
          <h2 style="color:var(--neon-green);margin-bottom:10px">Payment Confirmed!</h2>
          <p>Your downloads are ready.</p>
          <a href="<?= APP_URL ?>/dashboard/orders" class="btn btn-primary mt-3">View Downloads</a>
        </div>

      <?php else: ?>
        <!-- Amount -->
        <div style="background:var(--bg-void);border:1px solid var(--border-glow);border-radius:var(--radius-sm);padding:20px;text-align:center;margin-bottom:24px">
          <div style="font-size:0.75rem;color:var(--text-muted);letter-spacing:0.15em;margin-bottom:8px">AMOUNT DUE (USD)</div>
          <div style="font-family:'Orbitron',monospace;font-size:2.2rem;font-weight:700;color:var(--neon-green)"><?= Str::formatMoney($total) ?></div>
          <?php if ($cryptoEstimate): ?>
            <div style="margin-top:6px;font-size:0.9rem;color:var(--neon-cyan)">
              ≈ <?= number_format($cryptoEstimate, 8) ?> <?= Str::e($cryptoCoin) ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Countdown timer -->
        <div style="text-align:center;margin-bottom:24px">
          <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:4px">ORDER EXPIRES IN</div>
          <div class="countdown" id="countdown">30:00</div>
        </div>

        <!-- Wallet address -->
        <?php if ($nowEnabled): ?>
          <div style="margin-bottom:20px">
            <div style="font-size:0.7rem;color:var(--text-muted);letter-spacing:0.1em;margin-bottom:8px">
              <?= Str::e($cryptoCoin) ?> WALLET ADDRESS
            </div>
            <div class="wallet-address" id="walletAddr">
              <?= Str::e($address ?: 'Loading...') ?>
              <span class="copy-btn" onclick="copyAddress()" title="Copy address">📋</span>
            </div>
          </div>

          <!-- Status polling indicator -->
          <div id="paymentStatus" style="text-align:center;margin-bottom:20px;display:none">
            <div style="display:inline-flex;align-items:center;gap:10px;padding:12px 20px;background:#00d4ff10;border:1px solid #00d4ff40;border-radius:var(--radius-sm);font-size:0.85rem;color:var(--neon-cyan)">
              <span style="animation:spin 1s linear infinite;display:inline-block">⟳</span>
              Checking payment status...
            </div>
          </div>

        <?php else: ?>
          <!-- Manual mode fallback -->
          <div style="margin-bottom:20px">
            <div style="font-size:0.7rem;color:var(--text-muted);letter-spacing:0.1em;margin-bottom:8px"><?= Str::e($cryptoCoin) ?> WALLET ADDRESS</div>
            <div class="wallet-address" id="walletAddr">
              <?= Str::e($address) ?>
              <span class="copy-btn" onclick="copyAddress()" title="Copy">📋</span>
            </div>
          </div>
          <form action="<?= APP_URL ?>/payment/<?= $order['id'] ?>/confirm" method="POST">
            <?= CSRF::field() ?>
            <div class="form-group">
              <label>Transaction ID (TXID)</label>
              <input type="text" name="txid" class="form-control" placeholder="Paste your transaction hash here..." required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">✓ Submit Payment Proof</button>
          </form>
        <?php endif; ?>

        <!-- Instructions -->
        <div style="margin-top:24px;padding:16px;background:var(--bg-void);border-radius:var(--radius-sm);font-size:0.82rem;color:var(--text-muted)">
          <strong style="color:var(--text-secondary)">Instructions:</strong><br>
          1. Copy the wallet address above<br>
          2. Send exactly <strong style="color:var(--neon-green)"><?= $cryptoEstimate ? number_format($cryptoEstimate,8) . ' ' . Str::e($cryptoCoin) : Str::formatMoney($total) . ' worth of ' . Str::e($cryptoCoin) ?></strong><br>
          3. <?= $nowEnabled ? 'Payment is detected automatically — no action needed.' : 'Paste your TXID in the form above and click Submit.' ?><br>
          4. Downloads unlock once payment is confirmed.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<style>
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>
<script>
// Countdown timer
(function() {
  const el = document.getElementById('countdown');
  if (!el) return;
  let t = 30 * 60;
  setInterval(function() {
    if (t <= 0) { el.textContent = 'EXPIRED'; el.style.color = 'var(--error)'; return; }
    t--;
    const m = String(Math.floor(t / 60)).padStart(2, '0');
    const s = String(t % 60).padStart(2, '0');
    el.textContent = m + ':' + s;
  }, 1000);
})();

function copyAddress() {
  const addr = document.getElementById('walletAddr').innerText.replace('📋','').trim();
  navigator.clipboard.writeText(addr).then(function() {
    const btn = document.querySelector('.copy-btn');
    btn.textContent = '✓';
    setTimeout(() => btn.textContent = '📋', 2000);
  });
}

<?php if ($nowEnabled && $order['status'] !== 'completed'): ?>
// Auto-poll payment status every 30 seconds
(function() {
  document.getElementById('paymentStatus').style.display = 'block';
  setInterval(function() {
    fetch('<?= APP_URL ?>/api/payment/status/<?= $order['id'] ?>')
      .then(r => r.json())
      .then(function(data) {
        if (data.status === 'completed') {
          location.reload();
        }
      }).catch(() => {});
  }, 30000);
})();
<?php endif; ?>
</script>
