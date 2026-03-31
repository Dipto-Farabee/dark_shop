<?php
$adminUser = Auth::user();
$siteName  = SettingModel::get('site_name', APP_NAME);
$pendingCount = (int)(DB::queryOne("SELECT COUNT(*) as c FROM orders WHERE status IN ('pending','pending_verification')")['c'] ?? 0);
$currentPath  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Str::e($pageTitle ?? 'Admin') ?> — <?= Str::e($siteName) ?> Admin</title>
  <link rel="stylesheet" href="<?= APP_URL ?>/public/css/admin.css">
</head>
<body>
<div class="admin-layout">

  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <div class="sidebar-logo">
      <?= Str::e($siteName) ?>
      <span>// ADMIN PANEL</span>
    </div>

    <?php
    $sections = [
      'OVERVIEW' => [
        ['href'=>'/admin',               'icon'=>'⬡', 'label'=>'Dashboard'],
      ],
      'CATALOGUE' => [
        ['href'=>'/admin/products',      'icon'=>'📦', 'label'=>'Products'],
        ['href'=>'/admin/categories',    'icon'=>'🗂', 'label'=>'Categories'],
        ['href'=>'/admin/coupons',       'icon'=>'🎟', 'label'=>'Coupons'],
      ],
      'BUSINESS' => [
        ['href'=>'/admin/orders',        'icon'=>'🛒', 'label'=>'Orders', 'badge'=>$pendingCount],
        ['href'=>'/admin/users',         'icon'=>'👥', 'label'=>'Users'],
      ],
      'SYSTEM' => [
        ['href'=>'/admin/notifications', 'icon'=>'🔔', 'label'=>'Notifications'],
        ['href'=>'/admin/settings',      'icon'=>'⚙',  'label'=>'Settings'],
        ['href'=>'/admin/settings/payments','icon'=>'₿','label'=>'Payments'],
      ],
    ];
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']),'/');
    foreach ($sections as $sec => $links): ?>
      <div class="sidebar-section">
        <div class="sidebar-label"><?= $sec ?></div>
        <?php foreach ($links as $link):
          $active = rtrim($currentPath,'/')===rtrim($base.$link['href'],'/') ? 'active' : '';
        ?>
          <a href="<?= APP_URL . $link['href'] ?>" class="sidebar-link <?= $active ?>">
            <span class="icon"><?= $link['icon'] ?></span>
            <?= $link['label'] ?>
            <?php if (!empty($link['badge']) && $link['badge'] > 0): ?>
              <span class="badge"><?= $link['badge'] ?></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <div class="sidebar-section" style="margin-top:auto;padding-top:20px;border-top:1px solid var(--border)">
      <a href="<?= APP_URL ?>/" class="sidebar-link">← View Site</a>
      <a href="<?= APP_URL ?>/logout" class="sidebar-link">⇠ Logout</a>
    </div>
  </aside>

  <!-- Main area -->
  <div class="admin-main">
    <!-- Topbar -->
    <div class="admin-topbar">
      <div class="topbar-title"><?= Str::e($pageTitle ?? 'Dashboard') ?></div>
      <div class="topbar-right">
        <a href="<?= APP_URL ?>/admin/products/create" class="topbar-btn">＋ New Product</a>
        <div class="admin-user-pill">
          <div class="admin-avatar"><?= strtoupper(substr($adminUser['name'],0,1)) ?></div>
          <span style="font-size:0.85rem"><?= Str::e($adminUser['name']) ?></span>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="admin-content">
      <?= Flash::renderAll() ?>
      <?= $content ?>
    </div>
  </div>
</div>
<script src="<?= APP_URL ?>/public/js/admin.js"></script>
</body>
</html>
