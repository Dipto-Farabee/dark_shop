<?php $pageTitle = 'User: ' . $user['name']; ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
  <div class="page-title" style="margin-bottom:0">User: <?= Str::e($user['name']) ?></div>
  <?php if ($user['id'] !== Auth::id()): ?>
    <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>/impersonate" onsubmit="return confirm('You will be logged in as this user. Proceed?')">
      <?= CSRF::field() ?>
      <button type="submit" class="btn btn-outline" style="border-color:var(--neon-green);color:var(--neon-green)">
        <span style="font-size:1.1rem;vertical-align:middle;margin-right:6px">👁️</span> Login As User
      </button>
    </form>
  <?php endif; ?>
</div>
<div style="display:grid;grid-template-columns:340px 1fr;gap:24px">
  <div class="admin-form-card">
    <h3 style="font-size:0.8rem;color:var(--neon-green);letter-spacing:0.12em;margin-bottom:16px">// PROFILE</h3>
    <?php $rows=['Name'=>$user['name'],'Email'=>$user['email'],'Role'=>$user['role'],'Status'=>$user['status'],
      'Balance'=>'$'.number_format($user['wallet_balance'],2),'Referral Code'=>$user['referral_code'],
      'Email Verified'=>$user['email_verified']?'Yes':'No','Joined'=>date('M j, Y',strtotime($user['created_at']))];
    foreach ($rows as $k=>$v): ?>
      <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:0.85rem">
        <span style="color:var(--text-muted)"><?= $k ?></span>
        <span><?= Str::e((string)$v) ?></span>
      </div>
    <?php endforeach; ?>
    <div style="display:flex;flex-direction:column;gap:8px;margin-top:16px">
      <?php if ($user['status']==='active' && $user['role']!=='admin'): ?>
        <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>/ban" onsubmit="return confirm('Ban this user?')">
          <?= CSRF::field() ?><button class="btn btn-danger btn-sm" style="width:100%">Ban User</button>
        </form>
      <?php elseif ($user['status']==='banned'): ?>
        <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>/unban">
          <?= CSRF::field() ?><button class="btn btn-primary btn-sm" style="width:100%">Unban User</button>
        </form>
      <?php endif; ?>

      <?php if (!$user['email_verified']): ?>
        <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>/verify" onsubmit="return confirm('Force verify this email?')">
          <?= CSRF::field() ?><button class="btn btn-outline btn-sm" style="width:100%;border-color:var(--neon-purple);color:var(--neon-purple)">Mark Email Verified</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
  <div>
    <div class="admin-form-card" style="margin-bottom:24px">
      <h3 style="font-size:0.8rem;color:var(--neon-purple);letter-spacing:0.12em;margin-bottom:16px">// EDIT USER PROFILE</h3>
      <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>/edit" style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <?= CSRF::field() ?>
        <div>
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-input" value="<?= Str::e($user['name']) ?>" required>
        </div>
        <div>
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-input" value="<?= Str::e($user['email']) ?>" required>
        </div>
        <div>
          <label class="form-label">System Role</label>
          <select name="role" class="form-input">
            <option value="user" <?= $user['role']==='user'?'selected':'' ?>>Standard User</option>
            <option value="admin" <?= $user['role']==='admin'?'selected':'' ?>>Administrator</option>
          </select>
        </div>
        <div>
          <label class="form-label">Wallet Balance ($)</label>
          <input type="number" step="0.01" name="wallet_balance" class="form-input" value="<?= $user['wallet_balance'] ?>">
        </div>
        <div style="grid-column:1 / -1;text-align:right">
          <button type="submit" class="btn btn-purple">Save Changes</button>
        </div>
      </form>
    </div>

    <div class="admin-table-card">
      <div class="admin-table-header"><span class="admin-table-title">// ORDER HISTORY</span></div>
      <table>
        <thead><tr><th>#</th><th>Total</th><th>Coin</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
          <?php if (empty($orders)): ?>
            <tr><td colspan="5" style="text-align:center;padding:24px;color:var(--text-muted)">No orders.</td></tr>
          <?php else: $bm=['pending'=>'warning','pending_verification'=>'info','completed'=>'success','refunded'=>'purple','cancelled'=>'danger'];
          foreach ($orders as $o): ?>
            <tr>
              <td><a href="<?= APP_URL ?>/admin/orders/<?= $o['id'] ?>">#<?= $o['id'] ?></a></td>
              <td style="color:var(--neon-green)">$<?= number_format($o['total'],2) ?></td>
              <td><span class="badge badge-info"><?= Str::e($o['crypto_coin']??'-') ?></span></td>
              <td><span class="badge badge-<?= $bm[$o['status']]??'warning' ?>"><?= str_replace('_',' ',ucfirst($o['status'])) ?></span></td>
              <td><?= date('M j, Y', strtotime($o['created_at'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
