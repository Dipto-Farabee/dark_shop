<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">DARK<span style="color:var(--neon-purple)">SHOP</span></div>
    <div class="auth-subtitle">Reset your access credentials</div>
    <?= Flash::renderAll() ?>
    <form action="<?= APP_URL ?>/forgot-password" method="POST">
      <?= CSRF::field() ?>
      <div class="form-group">
        <label for="email">Email Address</label>
        <div class="input-group">
          <span class="input-icon">✉</span>
          <input id="email" type="email" name="email" class="form-control" placeholder="your@email.com" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">📨 Send Reset Link</button>
    </form>
    <div class="auth-footer mt-3"><a href="<?= APP_URL ?>/login">← Back to login</a></div>
  </div>
</div>
