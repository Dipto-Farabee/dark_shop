<div class="dashboard-layout">
  <?php require VIEW_PATH . '/dashboard/_sidebar.php'; ?>
  <div class="dash-content">
    <h2 style="margin-bottom:24px">My <span style="color:var(--neon-green)">Profile</span></h2>
    <?= Flash::renderAll() ?>
    <div style="max-width:560px">
      <form action="<?= APP_URL ?>/dashboard/profile" method="POST" class="card">
        <?= CSRF::field() ?>
        <div class="form-group">
          <label>Display Name</label>
          <input type="text" name="name" class="form-control" value="<?= Str::e($user['name']) ?>" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" class="form-control" value="<?= Str::e($user['email']) ?>" disabled style="opacity:0.5">
        </div>
        <div style="border-top:1px solid var(--border);padding-top:20px;margin:20px 0">
          <h3 style="font-size:0.8rem;color:var(--neon-cyan);letter-spacing:0.12em;margin-bottom:16px">// CHANGE PASSWORD</h3>
          <div class="form-group">
            <label>Current Password</label>
            <input type="password" name="current_password" class="form-control" placeholder="Leave blank to keep current">
          </div>
          <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" placeholder="Min 8 characters">
          </div>
        </div>
        <button type="submit" class="btn btn-primary">💾 Save Changes</button>
      </form>
    </div>
  </div>
</div>
