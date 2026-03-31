<?php $pageTitle = 'Products'; ?>
<div class="flex justify-between items-center mb-4">
  <div class="page-title">Products</div>
  <a href="<?= APP_URL ?>/admin/products/create" class="btn btn-primary">＋ Add Product</a>
</div>

<!-- Search -->
<form method="GET" class="flex gap-2 mb-4" style="max-width:400px">
  <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= Str::e($search) ?>">
  <button type="submit" class="btn btn-outline">Search</button>
</form>

<div class="admin-table-card">
  <table>
    <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Type</th><th>Status</th><th>Created</th><th></th></tr></thead>
    <tbody>
      <?php if (empty($result['data'])): ?>
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">No products found.</td></tr>
      <?php else: ?>
        <?php foreach ($result['data'] as $p): ?>
          <tr>
            <td>
              <strong><?= Str::e($p['title']) ?></strong><br>
              <span style="font-size:0.75rem;color:var(--text-muted)"><?= Str::e($p['slug']) ?></span>
            </td>
            <td><?= $p['category_id'] ?? '—' ?></td>
            <td style="color:var(--neon-green)">$<?= number_format($p['price'],2) ?>
              <?php if ($p['sale_price']): ?><br><span style="color:var(--neon-pink);font-size:0.75rem">Sale: $<?= number_format($p['sale_price'],2) ?></span><?php endif; ?>
            </td>
            <td><span class="badge badge-info"><?= $p['type'] ?></span></td>
            <td>
              <?php $sc=['active'=>'success','draft'=>'warning','inactive'=>'danger']; ?>
              <span class="badge badge-<?= $sc[$p['status']] ?? 'warning' ?>"><?= $p['status'] ?></span>
            </td>
            <td><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
            <td>
              <a href="<?= APP_URL ?>/admin/products/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
              <form method="POST" action="<?= APP_URL ?>/admin/products/delete/<?= $p['id'] ?>" style="display:inline" onsubmit="return confirm('Delete this product?')">
                <?= CSRF::field() ?>
                <button type="submit" class="btn btn-sm btn-danger">Del</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Pagination -->
<?php if ($result['last_page'] > 1): ?>
  <div class="flex gap-2 mt-4">
    <?php for ($i=1; $i<=$result['last_page']; $i++): ?>
      <a href="?q=<?= urlencode($search) ?>&page=<?= $i ?>" class="btn btn-sm <?= $i===$result['current_page'] ? 'btn-primary' : 'btn-outline' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
<?php endif; ?>
