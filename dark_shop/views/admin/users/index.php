<?php $pageTitle = 'Users'; ?>
<div class="flex justify-between items-center mb-4">
  <div class="page-title">Users</div>
</div>
<form method="GET" class="flex gap-2 mb-4" style="max-width:400px">
  <input type="text" name="q" class="form-control" placeholder="Search by name or email..." value="<?= Str::e($search) ?>">
  <button type="submit" class="btn btn-outline">Search</button>
</form>
<div class="admin-table-card">
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Balance</th><th>Status</th><th>Joined</th><th></th></tr></thead>
    <tbody>
      <?php if (empty($result['data'])): ?>
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">No users found.</td></tr>
      <?php else: foreach ($result['data'] as $u): ?>
        <tr>
          <td><strong><?= Str::e($u['name']) ?></strong></td>
          <td style="color:var(--text-muted)"><?= Str::e($u['email']) ?></td>
          <td><span class="badge <?= $u['role']==='admin'?'badge-purple':'badge-info' ?>"><?= $u['role'] ?></span></td>
          <td style="color:var(--neon-green)">$<?= number_format($u['wallet_balance'],2) ?></td>
          <td><span class="badge <?= $u['status']==='active'?'badge-success':'badge-danger' ?>"><?= $u['status'] ?></span></td>
          <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
          <td>
            <a href="<?= APP_URL ?>/admin/users/<?= $u['id'] ?>" class="btn btn-sm btn-outline">View</a>
            <?php if ($u['status']==='active' && $u['role']!=='admin'): ?>
              <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $u['id'] ?>/ban" style="display:inline" onsubmit="return confirm('Ban this user?')">
                <?= CSRF::field() ?><button class="btn btn-sm btn-danger">Ban</button>
              </form>
            <?php elseif ($u['status']==='banned'): ?>
              <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $u['id'] ?>/unban" style="display:inline">
                <?= CSRF::field() ?><button class="btn btn-sm btn-primary">Unban</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?php if ($result['last_page'] > 1): ?>
  <div class="flex gap-2 mt-4">
    <?php for ($i=1;$i<=$result['last_page'];$i++): ?>
      <a href="?q=<?= urlencode($search) ?>&page=<?= $i ?>" class="btn btn-sm <?= $i===$result['current_page']?'btn-primary':'btn-outline' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
<?php endif; ?>
