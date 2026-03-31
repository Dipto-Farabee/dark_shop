<?php $user = Auth::user(); ?>
<div class="dash-sidebar">
  <div class="dash-user">
    <div class="dash-avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div>
    <div class="dash-username"><?= Str::e($user['name']) ?></div>
    <div class="dash-email"><?= Str::e($user['email']) ?></div>
  </div>
  <nav class="dash-nav">
    <?php
    $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $navItems = [
      ['href'=>'/dashboard',               'icon'=>'⬡', 'label'=>'Overview'],
      ['href'=>'/dashboard/orders',        'icon'=>'📦', 'label'=>'My Orders'],
      ['href'=>'/dashboard/downloads',     'icon'=>'⬇', 'label'=>'Downloads'],
      ['href'=>'/dashboard/wallet',        'icon'=>'💎', 'label'=>'Wallet'],
      ['href'=>'/dashboard/notifications', 'icon'=>'🔔', 'label'=>'Notifications'],
      ['href'=>'/dashboard/profile',       'icon'=>'👤', 'label'=>'Profile'],
      ['href'=>'/logout',                  'icon'=>'→',  'label'=>'Logout'],
    ];
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']),'/');
    foreach ($navItems as $nav):
      $active = rtrim($current,'/')===rtrim($base.$nav['href'],'/') ? 'active' : '';
    ?>
    <a href="<?= APP_URL . $nav['href'] ?>" class="<?= $active ?>">
      <span class="icon"><?= $nav['icon'] ?></span>
      <?= $nav['label'] ?>
    </a>
    <?php endforeach; ?>
  </nav>
</div>
