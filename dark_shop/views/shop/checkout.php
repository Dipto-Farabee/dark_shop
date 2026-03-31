<div style="padding:48px 0">
  <div class="container">
    <h1 style="margin-bottom:32px">Secure <span style="color:var(--neon-green)">Checkout</span></h1>

    <?= Flash::renderAll() ?>

    <div class="checkout-grid">
      <!-- Left: Payment method -->
      <div>
        <div class="card mb-4" style="padding:0;overflow:hidden">
          <div class="checkout-section-title">🔐 Select Payment Coin</div>
          <?php if (empty($coins)): ?>
            <div style="padding:24px;color:var(--text-muted)">No payment methods configured. Contact admin.</div>
          <?php else: ?>
            <form action="<?= APP_URL ?>/checkout" method="POST" id="checkoutForm">
              <?= CSRF::field() ?>
              <div class="coin-selector">
                <?php foreach ($coins as $coin): ?>
                  <label class="coin-label">
                    <input type="radio" name="coin" value="<?= Str::e($coin['coin']) ?>" required
                           <?= $loop_idx??0 === 0 ? 'checked' : '' ?>>
                    <div class="coin-box">
                      <span class="coin-icon">
                        <?= match($coin['coin']) {
                          'BTC'  => '₿',
                          'ETH'  => 'Ξ',
                          'USDT' => '₮',
                          'LTC'  => 'Ł',
                          'XMR'  => 'ɱ',
                          default=> '🪙'
                        } ?>
                      </span>
                      <strong><?= Str::e($coin['coin']) ?></strong>
                      <span style="color:var(--text-muted);font-size:0.75rem"><?= Str::e($coin['name']) ?></span>
                    </div>
                  </label>
                <?php endforeach; ?>
              </div>
              <div style="padding:0 20px 20px">
                <button type="submit" class="btn btn-primary btn-block btn-lg animate-pulse-glow">
                  ⚡ Proceed to Payment
                </button>
              </div>
            </form>
          <?php endif; ?>
        </div>

        <!-- Coupon -->
        <div class="card" style="padding:0;overflow:hidden">
          <div class="checkout-section-title">🎟 Apply Coupon Code</div>
          <div style="padding:20px">
            <?php if ($couponCode): ?>
              <div class="flash flash-success">✓ Coupon <strong><?= Str::e($couponCode) ?></strong> applied — saving <?= Str::formatMoney($discount) ?></div>
            <?php endif; ?>
            <form action="<?= APP_URL ?>/checkout/apply-coupon" method="GET" class="flex gap-2">
              <input type="text" name="coupon" class="form-control" placeholder="COUPON CODE"
                     value="<?= Str::e($couponCode) ?>" style="text-transform:uppercase">
              <button type="submit" class="btn btn-outline" style="white-space:nowrap">Apply</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Right: Order summary -->
      <div>
        <div class="card" style="padding:0;overflow:hidden;position:sticky;top:90px">
          <div class="checkout-section-title" style="display:flex;justify-content:space-between;align-items:center">
            <span>🛒 Order Summary</span>
            <form action="<?= APP_URL ?>/cart/empty" method="POST" onsubmit="return confirm('Empty your cart?')">
              <?= CSRF::field() ?>
              <button type="submit" class="btn btn-outline btn-sm" style="padding:4px 10px; font-size:0.75rem; border-color:var(--neon-purple); color:var(--neon-purple); background:rgba(188, 19, 254, 0.1);">
                ✕ Empty Cart
              </button>
            </form>
          </div>
          <div style="padding:20px">
            <?php foreach ($items as $item): ?>
              <div class="flex justify-between items-center mb-3 gap-2">
                <div class="flex gap-2 items-center">
                  <div style="width:44px;height:44px;background:var(--bg-void);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <?php if ($item['preview_image']): ?>
                      <img src="<?= APP_URL ?>/public/uploads/images/<?= Str::e($item['preview_image']) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:6px">
                    <?php else: ?>📦<?php endif; ?>
                  </div>
                  <div>
                    <div style="font-size:0.85rem;font-weight:600"><?= Str::e($item['title']) ?></div>
                    <div style="font-size:0.75rem;color:var(--text-muted)">Digital Product</div>
                  </div>
                </div>
                <div style="font-weight:700;color:var(--neon-green);white-space:nowrap"><?= Str::formatMoney($item['price']) ?></div>
              </div>
            <?php endforeach; ?>

            <div style="border-top:1px solid var(--border);margin-top:16px;padding-top:16px">
              <div class="flex justify-between mb-2">
                <span style="color:var(--text-muted)">Subtotal</span>
                <span><?= Str::formatMoney($subtotal) ?></span>
              </div>
              <?php if ($discount > 0): ?>
                <div class="flex justify-between mb-2">
                  <span style="color:var(--neon-green)">Discount</span>
                  <span style="color:var(--neon-green)">−<?= Str::formatMoney($discount) ?></span>
                </div>
              <?php endif; ?>
              <div class="flex justify-between" style="padding-top:12px;border-top:1px solid var(--border);margin-top:12px">
                <strong style="font-family:'Orbitron',monospace;font-size:0.85rem">TOTAL</strong>
                <strong style="font-family:'Orbitron',monospace;font-size:1.3rem;color:var(--neon-green)"><?= Str::formatMoney($total) ?></strong>
              </div>
            </div>

            <div style="margin-top:20px;padding:16px;background:var(--bg-void);border-radius:var(--radius-sm);font-size:0.8rem;color:var(--text-muted)">
              🔒 Your payment is secured with end-to-end encryption.<br>
              ⚡ Downloads unlock immediately after confirmation.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
