<div class="auth-page">
  <div style="position:fixed;inset:0;background-image:linear-gradient(#7b2fff04 1px,transparent 1px),linear-gradient(90deg,#7b2fff04 1px,transparent 1px);background-size:60px 60px;pointer-events:none;z-index:0"></div>

  <div class="auth-card" style="max-width:520px">
    <div class="auth-logo">DARK<span style="color:var(--neon-purple)">SHOP</span></div>
    <div class="auth-subtitle">Create your account & start downloading</div>

    <?= Flash::renderAll() ?>

    <form action="<?= APP_URL ?>/register" method="POST">
      <?= CSRF::field() ?>
      <?php if (!empty($_GET['ref'])): ?>
        <input type="hidden" name="ref" value="<?= Str::e($_GET['ref']) ?>">
      <?php endif; ?>

      <div class="form-group">
        <label for="name">Full Name</label>
        <div class="input-group">
          <span class="input-icon">👤</span>
          <input id="name" type="text" name="name" class="form-control" placeholder="Your name" required value="<?= Str::e($_POST['name'] ?? '') ?>">
        </div>
      </div>
      <div class="form-group">
        <label for="email">Email Address</label>
        <div class="input-group">
          <span class="input-icon">✉</span>
          <input id="email" type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= Str::e($_POST['email'] ?? '') ?>">
        </div>
      </div>
      <div class="grid-2" style="gap:16px">
        <div class="form-group">
          <label for="password">Password</label>
          <input id="password" type="password" name="password" class="form-control" placeholder="Min 8 chars" required>
        </div>
        <div class="form-group">
          <label for="password_confirm">Confirm Password</label>
          <input id="password_confirm" type="password" name="password_confirm" class="form-control" placeholder="Repeat password" required>
        </div>
      </div>
      <div class="form-group" id="couponField" style="display:none">
        <label for="ref_code">Referral Code (optional)</label>
        <input id="ref_code" type="text" name="ref" class="form-control" placeholder="XXXXXXXX" value="<?= Str::e($_GET['ref'] ?? '') ?>">
      </div>
      <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:20px">
        By registering you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
      </p>
      <button type="submit" class="btn btn-primary btn-block btn-lg">
        <span>🚀</span> Initialize Account
      </button>
    </form>

    <div class="auth-footer mt-3">
      Already have an account? <a href="<?= APP_URL ?>/login">Sign in</a>
    </div>
  </div>
</div>
