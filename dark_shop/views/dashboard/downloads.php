<div class="dashboard-layout">
  <?php require VIEW_PATH . '/dashboard/_sidebar.php'; ?>
  <div class="dash-content">
    <h2 style="margin-bottom:24px">My <span style="color:var(--neon-green)">Downloads</span></h2>
    <?php if (empty($downloads)): ?>
      <div style="text-align:center;padding:80px;color:var(--text-muted)">
        <div style="font-size:3rem;margin-bottom:16px">⬇</div>
        <p>No downloads yet.</p>
      </div>
    <?php else: ?>
      <div class="grid-3">
        <?php foreach ($downloads as $dl): ?>
          <div class="card">
            <div style="font-size:2rem;margin-bottom:12px">📦</div>
            <div style="font-weight:700;margin-bottom:6px"><?= Str::e($dl['title']) ?></div>
            <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:12px">
              Order #<?= $dl['order_id'] ?> · <?= $dl['download_count'] ?> downloads
              <?php if ($dl['expires_at']): ?>
                · Expires <?= date('M j, Y', strtotime($dl['expires_at'])) ?>
              <?php endif; ?>
            </div>
            <a href="<?= APP_URL ?>/download?token=<?= urlencode($dl['token']) ?>" class="btn btn-primary btn-sm btn-block">⬇ Download</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
