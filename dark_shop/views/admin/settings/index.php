<?php $pageTitle = 'Settings'; ?>
<div class="page-title">Site Settings</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
  <!-- General -->
  <div class="admin-form-card">
    <h3 style="font-size:0.8rem;color:var(--neon-green);letter-spacing:0.12em;margin-bottom:20px">// GENERAL</h3>
    <form action="<?= APP_URL ?>/admin/settings" method="POST" enctype="multipart/form-data">
      <?= CSRF::field() ?>
      <?php $fields=[
        ['site_name',    'text',  'Site Name'],
        ['site_tagline', 'text',  'Site Tagline'],
        ['site_email',   'email', 'Contact Email'],
      ];
      foreach ($fields as [$key,$type,$label]): ?>
        <div class="form-group">
          <label><?= $label ?></label>
          <input type="<?= $type ?>" name="<?= $key ?>" class="form-control" value="<?= Str::e($settings[$key]??'') ?>">
        </div>
      <?php endforeach; ?>
      <div class="form-group" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <label style="margin-bottom:0">Maintenance Mode</label>
        <label class="toggle">
          <input type="checkbox" name="maintenance_mode" value="1" <?= !empty($settings['maintenance_mode'])?'checked':'' ?>>
          <span class="toggle-slider"></span>
        </label>
      </div>

      <div class="form-group" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
        <label style="margin-bottom:0">Require Email Verification on Registration</label>
        <label class="toggle">
          <input type="checkbox" name="require_email_verification" value="1" <?= !isset($settings['require_email_verification']) || !empty($settings['require_email_verification']) ? 'checked' : '' ?>>
          <span class="toggle-slider"></span>
        </label>
      </div>
      <button type="submit" class="btn btn-primary">💾 Save Settings</button>
    </form>
  </div>

  <!-- SMTP -->
  <div class="admin-form-card">
    <h3 style="font-size:0.8rem;color:var(--neon-cyan);letter-spacing:0.12em;margin-bottom:20px">// SMTP EMAIL</h3>
    <form action="<?= APP_URL ?>/admin/settings" method="POST">
      <?= CSRF::field() ?>
      <?php $smtp=[
        ['mail_host',       'text',     'SMTP Host'],
        ['mail_port',       'number',   'SMTP Port'],
        ['mail_username',   'email',    'SMTP Username'],
        ['mail_password',   'password', 'SMTP Password'],
        ['mail_encryption', 'text',     'Encryption (tls/ssl)'],
      ];
      foreach ($smtp as [$key,$type,$label]): ?>
        <div class="form-group">
          <label><?= $label ?></label>
          <input type="<?= $type ?>" name="<?= $key ?>" class="form-control"
                 value="<?= $type==='password' ? '' : Str::e($settings[$key]??'') ?>"
                 placeholder="<?= $type==='password'?'Leave blank to keep current':'' ?>">
        </div>
      <?php endforeach; ?>
      <button type="submit" class="btn btn-purple">💾 Save SMTP</button>
    </form>
  </div>
</div>
