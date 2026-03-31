<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>404 — Page Not Found</title>
  <link rel="stylesheet" href="<?= defined('APP_URL') ? APP_URL : '' ?>/public/css/style.css">
</head>
<body>
  <div style="min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:40px">
    <div>
      <div style="font-family:'Orbitron',monospace;font-size:8rem;font-weight:900;color:var(--neon-green);opacity:0.15;line-height:1">404</div>
      <h1 style="font-size:1.8rem;margin-bottom:16px;margin-top:-40px">Page Not Found</h1>
      <p style="color:var(--text-muted);margin-bottom:32px">The page you're looking for doesn't exist or has been moved.</p>
      <a href="<?= defined('APP_URL') ? APP_URL : '/' ?>/" class="btn btn-primary">← Return Home</a>
    </div>
  </div>
</body>
</html>
