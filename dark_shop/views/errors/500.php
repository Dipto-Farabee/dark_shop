<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>500 — Server Error</title>
  <link rel="stylesheet" href="<?= defined('APP_URL') ? APP_URL : '' ?>/public/css/style.css">
</head>
<body>
  <div style="min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:40px">
    <div>
      <div style="font-family:'Orbitron',monospace;font-size:8rem;font-weight:900;color:var(--neon-pink);opacity:0.15;line-height:1">500</div>
      <h1 style="font-size:1.8rem;margin-bottom:16px;margin-top:-40px">Server Error</h1>
      <p style="color:var(--text-muted);margin-bottom:32px">Something went wrong on our end. We're already on it.</p>
      <a href="<?= defined('APP_URL') ? APP_URL : '/' ?>/" class="btn btn-outline">← Return Home</a>
    </div>
  </div>
</body>
</html>
