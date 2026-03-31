<div style="padding:40px 0">
  <div class="container">
    <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
      <div>
        <h1 style="font-size:1.4rem;margin-bottom:4px">Digital <span style="color:var(--neon-green)">Products</span></h1>
        <p style="font-size:0.85rem"><?= number_format($result['total']) ?> products found</p>
      </div>
      <!-- Sort -->
      <form method="GET" action="<?= APP_URL ?>/shop" class="flex gap-2 items-center flex-wrap">
        <input type="hidden" name="q" value="<?= Str::e($q) ?>">
        <input type="hidden" name="category" value="<?= $categoryId ?>">
        <select name="sort" class="form-control" style="width:180px" onchange="this.form.submit()">
          <option value="newest"     <?= $sort==='newest'     ?'selected':'' ?>>Newest First</option>
          <option value="price_asc"  <?= $sort==='price_asc'  ?'selected':'' ?>>Price: Low → High</option>
          <option value="price_desc" <?= $sort==='price_desc' ?'selected':'' ?>>Price: High → Low</option>
          <option value="popular"    <?= $sort==='popular'    ?'selected':'' ?>>Most Popular</option>
        </select>
      </form>
    </div>

    <!-- Categories filter strip -->
    <div class="flex flex-wrap gap-2 mb-4">
      <a href="<?= APP_URL ?>/shop<?= $q?"?q={$q}":'' ?>" class="category-chip <?= !$categoryId?'active':'' ?>">All</a>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= APP_URL ?>/shop?category=<?= $cat['id'] ?><?= $q?"&q={$q}":'' ?>"
           class="category-chip <?= $categoryId==$cat['id']?'active':'' ?>">
          <?= Str::e($cat['icon'].' '.$cat['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($result['data'])): ?>
      <div style="text-align:center;padding:80px 0;color:var(--text-muted)">
        <div style="font-size:4rem;margin-bottom:16px">🔍</div>
        <h3 style="margin-bottom:8px">No products found</h3>
        <p>Try a different search term or browse all categories.</p>
        <a href="<?= APP_URL ?>/shop" class="btn btn-outline mt-3">Browse All</a>
      </div>
    <?php else: ?>
      <div class="grid-4">
        <?php foreach ($result['data'] as $product): ?>
          <a href="<?= APP_URL ?>/product/<?= $product['slug'] ?>" class="product-card" style="display:block;text-decoration:none">
            <div class="product-thumb">
              <?php if ($product['preview_image']): ?>
                <img src="<?= APP_URL ?>/public/uploads/images/<?= Str::e($product['preview_image']) ?>" alt="<?= Str::e($product['title']) ?>">
              <?php else: ?>
                <div class="product-thumb-placeholder">📦</div>
              <?php endif; ?>
              <?php if ($product['sale_price']): ?><div class="product-badge badge-sale">SALE</div><?php endif; ?>
            </div>
            <div class="product-info">
              <div class="product-category"><?= Str::e($product['category_name'] ?? 'General') ?></div>
              <div class="product-title"><?= Str::e($product['title']) ?></div>
              <div class="product-footer">
                <div class="product-price">
                  <?= Str::formatMoney($product['sale_price'] ?: $product['price']) ?>
                  <?php if ($product['sale_price']): ?><span class="original"><?= Str::formatMoney($product['price']) ?></span><?php endif; ?>
                </div>
                <div class="stars"><?= str_repeat('★', min(5,(int)round($product['avg_rating']))) ?> <span style="font-size:0.7rem;color:var(--text-muted)">(<?= $product['review_count'] ?>)</span></div>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <?php if ($result['last_page'] > 1): ?>
        <div class="pagination mt-4">
          <?php for ($i = 1; $i <= $result['last_page']; $i++): ?>
            <a href="?q=<?= urlencode($q) ?>&category=<?= $categoryId ?>&sort=<?= $sort ?>&page=<?= $i ?>"
               class="page-btn <?= $i===$result['current_page']?'active':'' ?>"><?= $i ?></a>
          <?php endfor; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
