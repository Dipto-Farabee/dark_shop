<?php $pageTitle = 'Notifications'; ?>
<div class="page-title">Broadcast Notification</div>
<div style="max-width:560px" class="admin-form-card">
  <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:20px">Send a notification to all active users.</p>
  <form action="<?= APP_URL ?>/admin/notifications/broadcast" method="POST">
    <?= CSRF::field() ?>
    <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" placeholder="e.g. New Products Available" required></div>
    <div class="form-group"><label>Message</label><textarea name="message" class="form-control" rows="4" placeholder="Your message to all users..." required></textarea></div>
    <button type="submit" class="btn btn-primary" onclick="return confirm('Send to all users?')">📢 Broadcast</button>
  </form>
</div>
