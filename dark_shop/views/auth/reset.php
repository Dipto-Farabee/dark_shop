<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">DARK<span style="color:var(--neon-purple)">SHOP</span></div>
    <div class="auth-subtitle">Set your new password</div>
    <?= Flash::renderAll() ?>
    <form action="<?= APP_URL ?>/reset-password" method="POST">
      <?= CSRF::field() ?>
      <input type="hidden" name="token" value="<?= Str::e($token ?? '') ?>">
      <div class="form-group">
        <label for="password">New Password</label>
        <input id="password" type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
      </div>
      <div class="form-group">
        <label for="password_confirm">Confirm Password</label>
        <input id="password_confirm" type="password" name="password_confirm" class="form-control" placeholder="Repeat password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">🔐 Reset Password</button>
    </form>
  </div>
</div>
