<?php
require_once 'config.php';
if (isset($_SESSION['uid'])) redirect(BASE_URL.'pages/dashboard.php');

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = trim($_POST['username'] ?? '');
  $pass = $_POST['password'] ?? '';
  if ($user && $pass) {
    $s = db()->prepare("SELECT * FROM users WHERE username=? AND status='active' LIMIT 1");
    $s->execute([$user]);
    $u = $s->fetch();
    if ($u && password_verify($pass, $u['password'])) {
      if (passwordExpired($u)) {
        $_SESSION['_pw_expired_uid'] = $u['id'];
        redirect(BASE_URL.'change-password.php');
      }
      $_SESSION['uid']  = $u['id'];
      $_SESSION['name'] = $u['name'];
      $_SESSION['role'] = $u['role'];
      db()->prepare("UPDATE users SET last_login=NOW() WHERE id=?")->execute([$u['id']]);
      logActivity('login');
      redirect(BASE_URL.'pages/dashboard.php');
    }
  }
  $err = 'Invalid username or password.';
}
$pname = setting('pharmacy_name','PharmaCare Plus');
$ptag  = setting('tagline','Your Trusted Pharmacy');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login &mdash; <?= esc($pname) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
:root{--pr:#0d9488;--prh:#0f766e;--bg:#f0fdfa;--txt:#0f172a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;background:var(--bg)}
.split-left{flex:1;background:linear-gradient(145deg,#0f172a 0%,#134e4a 60%,#0891b2 100%);display:flex;flex-direction:column;justify-content:center;align-items:center;padding:60px;position:relative;overflow:hidden}
.split-left::before{content:'';position:absolute;top:-100px;right:-100px;width:400px;height:400px;background:rgba(13,148,136,.15);border-radius:50%;pointer-events:none}
.split-left::after{content:'';position:absolute;bottom:-80px;left:-80px;width:300px;height:300px;background:rgba(8,145,178,.1);border-radius:50%;pointer-events:none}
.brand-block{position:relative;z-index:1;text-align:center;color:#fff}
.brand-icon{width:80px;height:80px;background:rgba(255,255,255,.1);border:2px solid rgba(255,255,255,.2);border-radius:22px;display:grid;place-items:center;font-size:36px;margin:0 auto 20px;backdrop-filter:blur(10px)}
.brand-block h1{font-size:32px;font-weight:800;margin-bottom:8px}
.brand-block p{font-size:15px;opacity:.7;max-width:280px;line-height:1.6}
.feature-list{margin-top:40px;display:flex;flex-direction:column;gap:12px;width:100%;max-width:300px}
.feature-item{display:flex;align-items:center;gap:12px;color:rgba(255,255,255,.8);font-size:14px}
.feature-item i{color:#5eead4;font-size:16px;width:20px;text-align:center}
.split-right{width:440px;flex-shrink:0;display:flex;align-items:center;justify-content:center;padding:40px;background:#fff}
.login-box{width:100%;max-width:360px}
.login-box h2{font-size:26px;font-weight:800;color:var(--txt);margin-bottom:6px}
.login-box .sub{font-size:14px;color:#64748b;margin-bottom:32px}
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:13px;font-weight:700;color:#334155;margin-bottom:7px}
.inp-wrap{position:relative}
.inp-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:15px}
.inp{width:100%;padding:12px 14px 12px 42px;border:2px solid #e2e8f0;border-radius:10px;font-family:inherit;font-size:14.5px;outline:none;transition:border-color .2s,box-shadow .2s;color:var(--txt)}
.inp:focus{border-color:var(--pr);box-shadow:0 0 0 4px rgba(13,148,136,.1)}
.btn-login{width:100%;padding:14px;background:linear-gradient(135deg,var(--pr),#0891b2);color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:15px;font-weight:800;cursor:pointer;transition:opacity .2s,transform .15s;display:flex;align-items:center;justify-content:center;gap:9px;margin-top:8px}
.btn-login:hover{opacity:.9;transform:translateY(-1px)}
.err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:9px;padding:12px 15px;font-size:13.5px;display:flex;align-items:center;gap:9px;margin-bottom:20px}
.demo-box{background:#f0fdf4;border:1px dashed #86efac;border-radius:9px;padding:14px;margin-top:24px}
.demo-box h4{font-size:11.5px;font-weight:800;color:var(--pr);text-transform:uppercase;letter-spacing:.6px;margin-bottom:9px}
.demo-row{display:flex;justify-content:space-between;font-size:12.5px;color:#475569;margin-bottom:4px}
.demo-row code{background:#dcfce7;padding:2px 8px;border-radius:5px;color:#166534;font-size:12px}
@media(max-width:760px){.split-left{display:none}.split-right{width:100%}}
</style>
</head>
<body>
<div class="split-left">
  <div class="brand-block">
    <div class="brand-icon"><i class="fa-solid fa-capsules"></i></div>
    <h1><?= esc($pname) ?></h1>
    <p><?= esc($ptag) ?></p>
    <div class="feature-list">
      <div class="feature-item"><i class="fa-solid fa-cash-register"></i> Fast &amp; modern Point of Sale</div>
      <div class="feature-item"><i class="fa-solid fa-boxes-stacked"></i> Real-time inventory tracking</div>
      <div class="feature-item"><i class="fa-solid fa-file-prescription"></i> Prescription management</div>
      <div class="feature-item"><i class="fa-solid fa-chart-line"></i> Sales reports &amp; analytics</div>
      <div class="feature-item"><i class="fa-solid fa-truck"></i> Purchase order management</div>
    </div>
  </div>
</div>
<div class="split-right">
  <div class="login-box">
    <h2>Welcome back</h2>
    <p class="sub">Sign in to your pharmacy dashboard</p>
    <?php if($err): ?><div class="err"><i class="fa-solid fa-circle-xmark"></i><?= esc($err) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Username</label>
        <div class="inp-wrap"><i class="fa-solid fa-user"></i>
          <input type="text" name="username" class="inp" placeholder="Enter username" value="<?= esc($_POST['username']??'') ?>" autofocus required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="inp-wrap"><i class="fa-solid fa-lock"></i>
          <input type="password" name="password" class="inp" placeholder="Enter password" required>
        </div>
      </div>
      <button type="submit" class="btn-login"><i class="fa-solid fa-right-to-bracket"></i> Sign In to Dashboard</button>
    </form>

  </div>
</div>
</body></html>
