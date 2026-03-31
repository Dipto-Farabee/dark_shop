<?php
$pageTitle = isset($product) ? 'Edit Product' : 'New Product';
$action    = isset($product)
  ? APP_URL . '/admin/products/edit/' . $product['id']
  : APP_URL . '/admin/products/create';
?>
<div class="page-title"><?= $pageTitle ?></div>
<form action="<?= $action ?>" method="POST" enctype="multipart/form-data">
  <?= CSRF::field() ?>
  <div style="display:grid;grid-template-columns:1fr 360px;gap:24px">
    <!-- Main -->
    <div>
      <div class="admin-form-card">
        <div class="form-group">
          <label>Product Title *</label>
          <input type="text" name="title" class="form-control" required value="<?= Str::e($product['title'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" class="form-control" rows="8"><?= Str::e($product['description'] ?? '') ?></textarea>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label>Price ($) *</label>
            <input type="number" name="price" class="form-control" step="0.01" min="0" required value="<?= $product['price'] ?? '' ?>">
          </div>
          <div class="form-group">
            <label>Sale Price ($)</label>
            <input type="number" name="sale_price" class="form-control" step="0.01" min="0" value="<?= $product['sale_price'] ?? '' ?>">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label>Download Limit</label>
            <input type="number" name="download_limit" class="form-control" min="1" placeholder="Blank = unlimited" value="<?= $product['download_limit'] ?? '' ?>">
          </div>
          <div class="form-group">
            <label>Expiry Days</label>
            <input type="number" name="expiry_days" class="form-control" min="1" placeholder="Blank = never" value="<?= $product['expiry_days'] ?? '' ?>">
          </div>
        </div>
      </div>
    </div>

    <!-- Sidebar settings -->
    <div>
      <div class="admin-form-card mb-4">
        <div class="form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="active"   <?= ($product['status']??'')==='active'  ?'selected':'' ?>>Active</option>
            <option value="draft"    <?= ($product['status']??'')==='draft'   ?'selected':'' ?>>Draft</option>
            <option value="inactive" <?= ($product['status']??'')==='inactive'?'selected':'' ?>>Inactive</option>
          </select>
        </div>
        <div class="form-group">
          <label>Product Type</label>
          <select name="type" class="form-control">
            <option value="file"         <?= ($product['type']??'')==='file'        ?'selected':'' ?>>File Download</option>
            <option value="license"      <?= ($product['type']??'')==='license'     ?'selected':'' ?>>License Key</option>
            <option value="subscription" <?= ($product['type']??'')==='subscription'?'selected':'' ?>>Subscription</option>
          </select>
        </div>
        <div class="form-group">
          <label>Category</label>
          <select name="category_id" class="form-control">
            <option value="">— No Category —</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= ($product['category_id']??'')==$cat['id']?'selected':'' ?>>
                <?= Str::e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Tags</label>
          <div style="display:flex;flex-wrap:wrap;gap:8px;background:var(--bg-void);padding:12px;border:1px solid var(--border);border-radius:var(--radius)">
            <?php foreach ($tags as $tag): ?>
              <label style="display:flex;align-items:center;gap:5px;font-size:0.85rem;cursor:pointer">
                <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>"
                       <?= in_array($tag['id'], $productTags ?? []) ? 'checked' : '' ?>>
                <?= Str::e($tag['name']) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="admin-form-card mb-4">
        <div class="form-group">
          <label>Product File (ZIP, PDF, EXE, etc.)</label>
          <?php if (!empty($product['file_path'])): ?>
            <div style="margin-bottom:8px;padding:8px;background:var(--bg-void);border-radius:4px;font-size:0.8rem;color:var(--neon-green)">
              ✓ File uploaded: <?= Str::e(basename($product['file_path'])) ?>
            </div>
          <?php endif; ?>
          <input type="file" name="file" class="form-control">
        </div>
        <div class="form-group">
          <label>Preview Image</label>
          <?php if (!empty($product['preview_image'])): ?>
            <div style="margin-bottom:8px">
              <img src="<?= APP_URL ?>/public/uploads/images/<?= Str::e($product['preview_image']) ?>" style="max-height:80px;border-radius:4px">
            </div>
          <?php endif; ?>
          <input type="file" name="preview_image" class="form-control" accept="image/*">
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-block"><?= isset($product) ? '💾 Update Product' : '＋ Create Product' ?></button>
    </div>
  </div>
</form>
