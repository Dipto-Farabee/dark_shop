<div class="auth-page">
  <!-- Animated grid bg -->
  <div style="position:fixed;inset:0;background-image:linear-gradient(#00ff8804 1px,transparent 1px),linear-gradient(90deg,#00ff8804 1px,transparent 1px);background-size:60px 60px;pointer-events:none;z-index:0"></div>

  <div class="auth-card">
    <div class="auth-logo">DARK<span style="color:var(--neon-purple)">SHOP</span></div>
    <div class="auth-subtitle">Sign in to your account</div>

    <?= Flash::renderAll() ?>

    <form action="<?= APP_URL ?>/login" method="POST" id="loginForm">
      <?= CSRF::field() ?>
      <div class="form-group">
        <label for="email">Email Address</label>
        <div class="input-group">
          <span class="input-icon">✉</span>
          <input id="email" type="email" name="email" class="form-control"
                 placeholder="agent@darkweb.io" required
                 value="<?= Str::e($_POST['email'] ?? '') ?>">
        </div>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-group">
          <span class="input-icon">🔐</span>
          <input id="password" type="password" name="password" class="form-control"
                 placeholder="••••••••••" required>
        </div>
      </div>
      <div style="text-align:right;margin-bottom:24px">
        <a href="<?= APP_URL ?>/forgot-password" style="font-size:0.85rem;color:var(--text-muted)">Forgot password?</a>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg" id="loginBtn">
        <span>⚡</span> Access System
      </button>
    </form>

    <div class="auth-divider">OR</div>
    <div class="auth-footer">
      No account yet? <a href="<?= APP_URL ?>/register">Create one</a>
    </div>
  </div>
</div>
