<?php $pageTitle = 'Orders'; ?>
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
  <div class="page-title">Orders</div>
  <form method="GET" class="flex gap-2 flex-wrap">
    <input type="text" name="q" class="form-control" placeholder="Order # or email..." value="<?= Str::e($search) ?>" style="width:220px">
    <select name="status" class="form-control" style="width:180px" onchange="this.form.submit()">
      <option value="">All Statuses</option>
      <?php foreach (['pending','pending_verification','completed','refunded','cancelled'] as $s): ?>
        <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= str_replace('_',' ',ucfirst($s)) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-outline">Filter</button>
  </form>
</div>

<div class="admin-table-card">
  <table>
    <thead><tr><th>#</th><th>Customer</th><th>Items</th><th>Total</th><th>Coin</th><th>Status</th><th>Date</th><th></th></tr></thead>
    <tbody>
      <?php if (empty($result['data'])): ?>
        <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">No orders found.</td></tr>
      <?php else: ?>
        <?php $bm=['pending'=>'warning','pending_verification'=>'info','completed'=>'success','refunded'=>'purple','cancelled'=>'danger']; ?>
        <?php foreach ($result['data'] as $ord): ?>
          <tr>
            <td><strong>#<?= $ord['id'] ?></strong></td>
            <td><?= Str::e($ord['user_name']??'') ?><br><span style="font-size:0.75rem;color:var(--text-muted)"><?= Str::e($ord['user_email']??'') ?></span></td>
            <td><?= $ord['item_count'] ?></td>
            <td style="color:var(--neon-green)">$<?= number_format($ord['total'],2) ?></td>
            <td><span class="badge badge-info"><?= Str::e($ord['crypto_coin']??'-') ?></span></td>
            <td><span class="badge badge-<?= $bm[$ord['status']]??'warning' ?>"><?= str_replace('_',' ',ucfirst($ord['status'])) ?></span></td>
            <td><?= date('M j, Y', strtotime($ord['created_at'])) ?></td>
            <td><a href="<?= APP_URL ?>/admin/orders/<?= $ord['id'] ?>" class="btn btn-sm btn-outline">View</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php if ($result['last_page'] > 1): ?>
  <div class="flex gap-2 mt-4">
    <?php for ($i=1;$i<=$result['last_page'];$i++): ?>
      <a href="?q=<?= urlencode($search) ?>&status=<?= $status ?>&page=<?= $i ?>" class="btn btn-sm <?= $i===$result['current_page']?'btn-primary':'btn-outline' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
<?php endif; ?>
