<div class="dashboard-layout">
  <?php require VIEW_PATH . '/dashboard/_sidebar.php'; ?>
  <div class="dash-content">
    <h2 style="margin-bottom:24px">Notifications</h2>
    <?php if (empty($notifications)): ?>
      <div style="text-align:center;padding:80px;color:var(--text-muted)">
        <div style="font-size:3rem;margin-bottom:16px">🔔</div>
        <p>No notifications.</p>
      </div>
    <?php else: ?>
      <?php foreach ($notifications as $n): ?>
        <div class="card mb-3 flex gap-3" style="padding:16px">
          <div style="color:var(--neon-green);font-size:1.5rem;flex-shrink:0">🔔</div>
          <div>
            <div style="font-weight:700;margin-bottom:4px"><?= Str::e($n['title']) ?></div>
            <div style="font-size:0.85rem;color:var(--text-secondary)"><?= Str::e($n['message']) ?></div>
            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:8px"><?= Str::timeAgo($n['created_at']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
