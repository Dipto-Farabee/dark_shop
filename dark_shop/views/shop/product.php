<?php
$currentPrice = $product['sale_price'] ?: $product['price'];
$inCart = isset($_SESSION['cart'][$product['id']]);
?>
<div style="padding:48px 0">
  <div class="container">
    <a href="<?= APP_URL ?>/shop" style="color:var(--text-muted);font-size:0.85rem;display:inline-block;margin-bottom:24px">← Back to Shop</a>

    <div style="display:grid;grid-template-columns:1fr 380px;gap:40px;align-items:start">
      <!-- Left: Product info -->
      <div>
        <!-- Image -->
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-md);overflow:hidden;margin-bottom:28px">
          <?php if ($product['preview_image']): ?>
            <img src="<?= APP_URL ?>/public/uploads/images/<?= Str::e($product['preview_image']) ?>" alt="<?= Str::e($product['title']) ?>" style="width:100%;max-height:400px;object-fit:cover">
          <?php else: ?>
            <div style="width:100%;height:300px;display:flex;align-items:center;justify-content:center;font-size:5rem;background:var(--bg-void)">📦</div>
          <?php endif; ?>
        </div>

        <!-- Description -->
        <div class="card">
          <h2 style="font-size:0.8rem;letter-spacing:0.15em;color:var(--neon-green);margin-bottom:16px">// DESCRIPTION</h2>
          <div style="color:var(--text-secondary);line-height:1.9;white-space:pre-line"><?= nl2br(Str::e($product['description'])) ?></div>
        </div>

        <!-- Tags -->
        <?php if ($tags): ?>
          <div style="margin-top:20px;display:flex;flex-wrap:wrap;gap:8px">
            <?php foreach ($tags as $tag): ?>
              <a href="<?= APP_URL ?>/shop?q=<?= urlencode($tag['name']) ?>" class="tag tag-purple"># <?= Str::e($tag['name']) ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Reviews -->
        <div style="margin-top:40px">
          <h2 style="margin-bottom:24px">Customer <span style="color:var(--neon-green)">Reviews</span>
            <span style="font-size:0.8rem;color:var(--text-muted);font-family:'Rajdhani',sans-serif;font-weight:400;margin-left:12px">
              <?= number_format($product['avg_rating'],1) ?> ★ · <?= count($reviews) ?> reviews
            </span>
          </h2>

          <?php if (Auth::check() && !$userReview): ?>
            <div class="card mb-4">
              <h3 style="font-size:0.8rem;letter-spacing:0.15em;color:var(--neon-cyan);margin-bottom:16px">// WRITE A REVIEW</h3>
              <form action="<?= APP_URL ?>/product/<?= $product['slug'] ?>/review" method="POST">
                <?= CSRF::field() ?>
                <div class="form-group">
                  <label>Your Rating</label>
                  <div class="star-input">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                      <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" required>
                      <label for="star<?= $i ?>">★</label>
                    <?php endfor; ?>
                  </div>
                </div>
                <div class="form-group">
                  <label>Review</label>
                  <textarea name="review" class="form-control" placeholder="Share your experience..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Review</button>
              </form>
            </div>
          <?php elseif ($userReview): ?>
            <div class="card mb-4" style="border-color:#00ff8830">
              <p style="color:var(--neon-green);font-size:0.85rem">✓ You reviewed this product: <?= str_repeat('★', $userReview['rating']) ?></p>
            </div>
          <?php endif; ?>

          <?php if (empty($reviews)): ?>
            <p style="color:var(--text-muted)">No reviews yet. Be the first!</p>
          <?php else: ?>
            <?php foreach ($reviews as $review): ?>
              <div class="card mb-3">
                <div class="flex justify-between items-center mb-2">
                  <div>
                    <strong style="font-size:0.9rem"><?= Str::e($review['user_name']) ?></strong>
                    <span style="color:var(--neon-yellow);margin-left:10px"><?= str_repeat('★',$review['rating']) ?></span>
                  </div>
                  <span style="font-size:0.75rem;color:var(--text-muted)"><?= Str::timeAgo($review['created_at']) ?></span>
                </div>
                <p style="font-size:0.9rem"><?= Str::e($review['review']) ?></p>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Right: Sidebar -->
      <div style="position:sticky;top:90px">
        <div class="card" style="border-color:var(--border-glow)">
          <div class="product-category"><?= Str::e($product['category_name'] ?? 'Uncategorized') ?></div>
          <h1 style="font-size:1.3rem;margin-bottom:16px"><?= Str::e($product['title']) ?></h1>

          <div class="flex items-center gap-2 mb-3">
            <span class="stars"><?= str_repeat('★', min(5,(int)round($product['avg_rating']))) ?></span>
            <span style="font-size:0.8rem;color:var(--text-muted)"><?= number_format($product['avg_rating'],1) ?> (<?= $product['review_count'] ?> reviews)</span>
          </div>

          <div style="margin-bottom:24px">
            <div style="font-family:'Orbitron',monospace;font-size:2rem;font-weight:700;color:var(--neon-green)"><?= Str::formatMoney($currentPrice) ?></div>
            <?php if ($product['sale_price']): ?>
              <div style="color:var(--text-muted);text-decoration:line-through;font-size:0.9rem"><?= Str::formatMoney($product['price']) ?></div>
              <span class="tag tag-green" style="margin-top:8px;display:inline-block">
                <?= round((1 - $product['sale_price']/$product['price'])*100) ?>% OFF
              </span>
            <?php endif; ?>
          </div>

          <!-- Product meta -->
          <div style="background:var(--bg-void);border-radius:var(--radius-sm);padding:16px;margin-bottom:20px;font-size:0.85rem">
            <div class="flex justify-between mb-2"><span style="color:var(--text-muted)">Type</span><span><?= ucfirst($product['type']) ?></span></div>
            <div class="flex justify-between mb-2"><span style="color:var(--text-muted)">Downloads</span><span><?= $product['download_limit'] ?: '∞ Unlimited' ?></span></div>
            <div class="flex justify-between"><span style="color:var(--text-muted)">Expiry</span><span><?= $product['expiry_days'] ? $product['expiry_days'].' days' : 'Never' ?></span></div>
          </div>

          <!-- Add to Cart -->
          <form action="<?= APP_URL ?>/cart/add" method="POST" id="addToCartForm">
            <?= CSRF::field() ?>
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-bottom:10px">
              <?= $inCart ? '✓ In Cart — Update' : '🛒 Add to Cart' ?>
            </button>
          </form>
          <!-- Buy Now -->
          <form action="<?= APP_URL ?>/cart/buy_now" method="POST">
            <?= CSRF::field() ?>
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button type="submit" class="btn btn-outline btn-block">⚡ Buy Now</button>
          </form>

          <div style="margin-top:20px;font-size:0.75rem;color:var(--text-muted);text-align:center">
            🔒 Secure payment · ⚡ Instant delivery · 💎 Digital product
          </div>
        </div>

        <!-- Related -->
        <?php if ($related): ?>
          <div style="margin-top:24px">
            <h3 style="font-size:0.8rem;letter-spacing:0.15em;color:var(--text-muted);margin-bottom:16px">// RELATED PRODUCTS</h3>
            <?php foreach ($related as $rel): ?>
              <a href="<?= APP_URL ?>/product/<?= $rel['slug'] ?>" class="card flex gap-2 items-center mb-2" style="padding:12px;text-decoration:none">
                <div style="width:48px;height:48px;border-radius:6px;background:var(--bg-void);display:flex;align-items:center;justify-content:center;flex-shrink:0">📦</div>
                <div>
                  <div style="font-size:0.85rem;font-weight:600;color:var(--text-primary)"><?= Str::e($rel['title']) ?></div>
                  <div style="font-size:0.8rem;color:var(--neon-green)"><?= Str::formatMoney($rel['sale_price']?:$rel['price']) ?></div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
