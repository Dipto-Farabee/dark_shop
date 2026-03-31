<?php $pageTitle = 'Categories'; ?>
<div class="flex justify-between items-center mb-4">
  <div class="page-title">Categories</div>
</div>
<div style="display:grid;grid-template-columns:1fr 340px;gap:24px">
  <div class="admin-table-card">
    <table>
      <thead><tr><th>Icon</th><th>Name</th><th>Slug</th><th>Products</th><th></th></tr></thead>
      <tbody>
        <?php if (empty($categories)): ?>
          <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted)">No categories yet.</td></tr>
        <?php else: foreach ($categories as $cat): ?>
          <tr>
            <td style="font-size:1.5rem"><?= Str::e($cat['icon']) ?></td>
            <td><strong><?= Str::e($cat['name']) ?></strong></td>
            <td style="color:var(--text-muted)"><?= Str::e($cat['slug']) ?></td>
            <td><?= $cat['product_count'] ?></td>
            <td>
              <form method="POST" action="<?= APP_URL ?>/admin/categories/delete/<?= $cat['id'] ?>" style="display:inline" onsubmit="return confirm('Delete this category?')">
                <?= CSRF::field() ?><button class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <div class="admin-form-card">
    <h3 style="font-size:0.8rem;color:var(--neon-green);letter-spacing:0.12em;margin-bottom:16px">// ADD CATEGORY</h3>
    <form action="<?= APP_URL ?>/admin/categories" method="POST">
      <?= CSRF::field() ?>
      <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" placeholder="e.g. Software" required></div>
      <button type="submit" class="btn btn-primary btn-block">＋ Add Category</button>
    </form>
  </div>
</div>
