<?php
$siteName = SettingModel::get('site_name', APP_NAME);
$siteLogo = SettingModel::get('site_logo', '');
$user     = Auth::user();
$cartCount= count($_SESSION['cart'] ?? []);
$unreadNotif = $user ? (int)DB::queryOne('SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0', [$user['id']])['cnt'] : 0;
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Str::e($title ?? $siteName) ?> — <?= Str::e($siteName) ?></title>
  <meta name="description" content="<?= Str::e($metaDesc ?? 'The ultimate dark-themed digital product marketplace. Download software, e-books, courses and more.') ?>">
  <link rel="stylesheet" href="<?= APP_URL ?>/public/css/style.css">
  <link rel="icon" href="<?= APP_URL ?>/public/images/favicon.ico" type="image/x-icon">
</head>
<body>

<?php if (Auth::isImpersonating()): ?>
<div style="background:var(--neon-green);color:#000;text-align:center;padding:12px;font-family:'Orbitron',monospace;font-size:0.8rem;font-weight:700;letter-spacing:0.05em;position:sticky;top:0;z-index:9999;box-shadow:0 0 20px rgba(0,255,136,0.3)">
  ⚠️ YOU ARE CURRENTLY IMPERSONATING USER: <?= Str::e(Auth::user()['name']) ?> 
  <a href="<?= APP_URL ?>/admin/impersonate/leave" style="color:#000;text-decoration:underline;margin-left:15px;background:rgba(0,0,0,0.1);padding:4px 10px;border-radius:4px">Return to Admin Panel</a>
</div>
<?php endif; ?>

<!-- ── Navbar ── -->
<nav class="navbar">
  <div class="nav-inner">
    <a href="<?= APP_URL ?>/" class="nav-brand">
      <?php if ($siteLogo): ?>
        <img src="<?= APP_URL ?>/public/uploads/images/<?= Str::e($siteLogo) ?>" alt="<?= Str::e($siteName) ?>" style="height:36px">
      <?php else: ?>
        DARK<span>SHOP</span>
      <?php endif; ?>
    </a>

    <div class="nav-links">
      <a href="<?= APP_URL ?>/">Home</a>
      <a href="<?= APP_URL ?>/shop">Shop</a>
      <a href="<?= APP_URL ?>/shop?category=software">Software</a>
      <a href="<?= APP_URL ?>/shop?category=ebooks">E-Books</a>
    </div>

    <div class="nav-actions">
      <!-- Search -->
      <form action="<?= APP_URL ?>/shop" method="GET" style="display:flex">
        <div class="search-bar" style="width:220px">
          <input type="text" name="q" placeholder="Search products..." value="<?= Str::e($_GET['q'] ?? '') ?>">
          <button type="submit">⌕</button>
        </div>
      </form>

      <!-- Cart -->
      <div style="display:flex;align-items:center;gap:5px">
        <a href="<?= APP_URL ?>/checkout" class="cart-icon" title="View Cart">
          🛒
          <?php if ($cartCount > 0): ?>
            <span class="cart-badge"><?= $cartCount ?></span>
          <?php endif; ?>
        </a>
        <?php if ($cartCount > 0): ?>
          <form action="<?= APP_URL ?>/cart/empty" method="POST" onsubmit="return confirm('Empty your cart?')" style="display:inline">
            <?= CSRF::field() ?>
            <button type="submit" title="Empty Cart" style="background:none;border:none;color:var(--neon-purple);cursor:pointer;font-size:0.75rem;padding:0;text-decoration:underline">Empty</button>
          </form>
        <?php endif; ?>
      </div>

      <?php if ($user): ?>
        <!-- Notifications -->
        <a href="<?= APP_URL ?>/dashboard/notifications" class="cart-icon" title="Notifications">
          🔔
          <?php if ($unreadNotif > 0): ?>
            <span class="cart-badge"><?= $unreadNotif ?></span>
          <?php endif; ?>
        </a>
        <a href="<?= APP_URL ?>/dashboard" class="btn btn-outline btn-sm">Dashboard</a>
        <?php if (Auth::isAdmin()): ?>
          <a href="<?= APP_URL ?>/admin" class="btn btn-purple btn-sm">Admin</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="<?= APP_URL ?>/login"    class="btn btn-outline btn-sm">Login</a>
        <a href="<?= APP_URL ?>/register" class="btn btn-primary btn-sm">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- ── Flash Messages ── -->
<div class="container" style="padding-top:12px">
  <?= Flash::renderAll() ?>
</div>

<!-- ── Page Content ── -->
<?= $content ?>

<!-- ── Footer ── -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">DARK<span style="color:var(--neon-purple)">SHOP</span></div>
        <p class="footer-desc">The ultimate cyberpunk digital marketplace. Instant downloads, secure payments, premium products.</p>
      </div>
      <div>
        <div class="footer-heading">Shop</div>
        <ul class="footer-links">
          <li><a href="<?= APP_URL ?>/shop">All Products</a></li>
          <li><a href="<?= APP_URL ?>/shop?category=software">Software</a></li>
          <li><a href="<?= APP_URL ?>/shop?category=ebooks">E-Books</a></li>
          <li><a href="<?= APP_URL ?>/shop?category=courses">Courses</a></li>
        </ul>
      </div>
      <div>
        <div class="footer-heading">Account</div>
        <ul class="footer-links">
          <li><a href="<?= APP_URL ?>/dashboard">Dashboard</a></li>
          <li><a href="<?= APP_URL ?>/dashboard/orders">My Orders</a></li>
          <li><a href="<?= APP_URL ?>/dashboard/downloads">Downloads</a></li>
          <li><a href="<?= APP_URL ?>/dashboard/wallet">Wallet</a></li>
        </ul>
      </div>
      <div>
        <div class="footer-heading">Support</div>
        <ul class="footer-links">
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Terms of Service</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="mailto:<?= Str::e(SettingModel::get('site_email','admin@darkshop.com')) ?>">Contact Us</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= Str::e($siteName) ?>. All rights reserved.</span>
      <span style="color:var(--neon-green);font-family:'Orbitron',monospace;font-size:0.7rem">SECURE · INSTANT · DIGITAL</span>
    </div>
  </div>
</footer>

<script>
  const APP_URL    = '<?= APP_URL ?>';
  const CSRF_TOKEN = '<?= CSRF::token() ?>';
</script>
<script src="<?= APP_URL ?>/public/js/main.js"></script>
</body>
</html>
