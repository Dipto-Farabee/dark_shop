<!-- ── Hero ── -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="container hero-content">
    <div class="hero-badge">⚡ Next-Gen Digital Marketplace</div>
    <h1 class="hero-title">
      The <span class="accent">Darkest</span><br>
      Digital <span class="accent2">Marketplace</span>
    </h1>
    <p class="hero-sub">Premium software, e-books, courses, and digital products — delivered instantly with crypto payments.</p>
    <div class="flex gap-2 flex-wrap">
      <a href="<?= APP_URL ?>/shop" class="btn btn-primary btn-lg">🛒 Browse Products</a>
      <a href="<?= APP_URL ?>/register" class="btn btn-outline btn-lg">⚡ Get Started Free</a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat"><div class="num"><?= number_format((int)DB::queryOne('SELECT COUNT(*) as c FROM products WHERE status="active"')['c']) ?>+</div><div class="lbl">Products</div></div>
      <div class="hero-stat"><div class="num"><?= number_format((int)DB::queryOne('SELECT COUNT(*) as c FROM users')['c']) ?>+</div><div class="lbl">Users</div></div>
      <div class="hero-stat"><div class="num"><?= number_format((int)DB::queryOne('SELECT COUNT(*) as c FROM orders WHERE status="completed"')['c']) ?>+</div><div class="lbl">Orders</div></div>
    </div>
  </div>
</section>

<!-- ── Categories ── -->
<section class="section" style="padding-top:40px;padding-bottom:40px">
  <div class="container">
    <div class="flex flex-wrap gap-2">
      <a href="<?= APP_URL ?>/shop" class="category-chip active">🎯 All Products</a>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= APP_URL ?>/shop?category=<?= $cat['id'] ?>" class="category-chip">
          <?= Str::e($cat['icon']) ?> <?= Str::e($cat['name']) ?>
          <span class="count"><?= $cat['product_count'] ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ── Featured Products ── -->
<section class="section" style="padding-top:40px">
  <div class="container">
    <div class="section-header flex justify-between items-center">
      <div>
        <div class="section-label">// FEATURED</div>
        <h2 class="section-title">Hot <span>Products</span></h2>
      </div>
      <a href="<?= APP_URL ?>/shop" class="btn btn-outline">View All →</a>
    </div>

    <?php if (empty($featured)): ?>
      <div style="text-align:center;padding:80px 20px;color:var(--text-muted)">
        <div style="font-size:3rem;margin-bottom:16px">📦</div>
        <p>No products yet. <a href="<?= APP_URL ?>/admin/products/create">Add the first one →</a></p>
      </div>
    <?php else: ?>
      <div class="grid-4">
        <?php foreach ($featured as $product): ?>
          <a href="<?= APP_URL ?>/product/<?= $product['slug'] ?>" class="product-card" style="display:block;text-decoration:none">
            <div class="product-thumb">
              <?php if ($product['preview_image']): ?>
                <img src="<?= APP_URL ?>/public/uploads/images/<?= Str::e($product['preview_image']) ?>" alt="<?= Str::e($product['title']) ?>">
              <?php else: ?>
                <div class="product-thumb-placeholder"><?= $product['category_name'] ? '💻' : '📦' ?></div>
              <?php endif; ?>
              <?php if ($product['sale_price']): ?>
                <div class="product-badge badge-sale">SALE</div>
              <?php endif; ?>
            </div>
            <div class="product-info">
              <div class="product-category"><?= Str::e($product['category_name'] ?? 'Uncategorized') ?></div>
              <div class="product-title"><?= Str::e($product['title']) ?></div>
              <div class="product-desc"><?= Str::e(Str::excerpt($product['description'] ?? '', 80)) ?></div>
              <div class="product-footer">
                <div class="product-price">
                  <?= Str::formatMoney($product['sale_price'] ?: $product['price']) ?>
                  <?php if ($product['sale_price']): ?><span class="original"><?= Str::formatMoney($product['price']) ?></span><?php endif; ?>
                </div>
                <div class="stars">
                  <?= str_repeat('★', min(5,(int)round($product['avg_rating']))) ?><?= str_repeat('☆', max(0, 5-(int)round($product['avg_rating']))) ?>
                  <span style="color:var(--text-muted);font-size:0.75rem">(<?= $product['review_count'] ?>)</span>
                </div>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ── Why Choose Us ── -->
<section class="section" style="background:var(--bg-card);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
  <div class="container">
    <div class="text-center" style="margin-bottom:48px">
      <div class="section-label">// WHY US</div>
      <h2 class="section-title">Why <span>Dark Shop</span>?</h2>
    </div>
    <div class="grid-4">
      <?php $features = [
        ['⚡','Instant Delivery','Downloads unlock the moment payment is confirmed — zero waiting.'],
        ['🔐','Crypto Payments','Pay with BTC, ETH, USDT, and more — fully anonymous.'],
        ['🛡','Secure Files','All files are stored on secure servers with access control.'],
        ['♾','Lifetime Access','Purchase once, download unlimited times within your limits.'],
      ]; foreach ($features as $f): ?>
        <div class="card text-center">
          <div style="font-size:2.5rem;margin-bottom:16px"><?= $f[0] ?></div>
          <h3 style="font-size:0.95rem;margin-bottom:10px"><?= $f[1] ?></h3>
          <p style="font-size:0.85rem"><?= $f[2] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
