<?php $pageTitle = 'Payment Settings'; ?>
<div class="page-title">Crypto Payment Settings</div>
<div class="admin-form-card" style="max-width:700px">
  <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:20px">
    Configure your NOWPayments API key for automatic crypto payment processing, or leave it blank to use manual wallet addresses.
  </p>

  <!-- NOWPayments API -->
  <div style="background:var(--bg-void);border:1px solid #00ff8820;border-radius:var(--radius);padding:20px;margin-bottom:24px">
    <h3 style="font-size:0.8rem;color:var(--neon-green);letter-spacing:0.12em;margin-bottom:16px">// NOWPAYMENTS API (Automatic)</h3>
    <form action="<?= APP_URL ?>/admin/settings/payments" method="POST">
      <?= CSRF::field() ?>
      <div class="form-group">
        <label>NOWPayments API Key</label>
        <input type="text" name="nowpayments_api_key" class="form-control"
               value="<?= Str::e($coins[0]['api_key'] ?? SettingModel::get('nowpayments_api_key','')) ?>"
               placeholder="Get from: https://nowpayments.io">
      </div>
      <div class="form-group">
        <label>IPN Secret Key</label>
        <input type="text" name="nowpayments_ipn_secret" class="form-control"
               value="<?= Str::e(SettingModel::get('nowpayments_ipn_secret','')) ?>"
               placeholder="From NOWPayments dashboard → IPN Settings">
      </div>
      <p style="font-size:0.78rem;color:var(--text-muted);margin-bottom:16px">
        Set your IPN callback URL in NOWPayments dashboard to:<br>
        <code style="color:var(--neon-cyan)"><?= APP_URL ?>/api/payment/webhook</code>
      </p>
      <button type="submit" class="btn btn-primary">💾 Save API Settings</button>
    </form>
  </div>

  <!-- Manual wallet addresses -->
  <h3 style="font-size:0.8rem;color:var(--neon-purple);letter-spacing:0.12em;margin-bottom:16px">// MANUAL WALLET ADDRESSES (Fallback)</h3>
  <form action="<?= APP_URL ?>/admin/settings/payments" method="POST">
    <?= CSRF::field() ?>
    <?php foreach ($coins as $coin): $k = strtolower($coin['coin']); ?>
      <div style="background:var(--bg-void);border:1px solid var(--border);border-radius:var(--radius);padding:16px;margin-bottom:16px">
        <div class="flex justify-between items-center mb-2">
          <strong style="font-size:1rem">
            <?= match($coin['coin']){'BTC'=>'₿ Bitcoin','ETH'=>'Ξ Ethereum','USDT'=>'₮ Tether','LTC'=>'Ł Litecoin','XMR'=>'ɱ Monero',default=>$coin['name']} ?>
          </strong>
          <label class="toggle" title="Enable/Disable">
            <input type="checkbox" name="<?= $k ?>_enabled" value="1" <?= $coin['enabled']?'checked':'' ?>>
            <span class="toggle-slider"></span>
          </label>
        </div>
        <input type="text" name="<?= $k ?>_address" class="form-control"
               value="<?= Str::e($coin['wallet_address']) ?>"
               placeholder="<?= Str::e($coin['coin']) ?> wallet address">
      </div>
    <?php endforeach; ?>
    <button type="submit" class="btn btn-purple">💾 Save Wallet Addresses</button>
  </form>
</div>
