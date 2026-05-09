<?php
require_once 'config.php';

$forcedUid = (int)($_SESSION['_pw_expired_uid'] ?? 0);
$loggedUid = (int)($_SESSION['uid'] ?? 0);
$activeUid = $forcedUid ?: $loggedUid;

if (!$activeUid) redirect(BASE_URL.'index.php');

$s = db()->prepare("SELECT * FROM users WHERE id=? AND status='active' LIMIT 1");
$s->execute([$activeUid]);
$u = $s->fetch();
if (!$u) { session_destroy(); redirect(BASE_URL.'index.php'); }

$forced = (bool)$forcedUid;
$days   = passwordExpiryDays($u['role']);
$err = '';
$ok  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $cur  = $_POST['current_password'] ?? '';
  $new  = $_POST['new_password']     ?? '';
  $conf = $_POST['confirm_password'] ?? '';

  if (!password_verify($cur, $u['password']))      $err = 'Current password is incorrect.';
  elseif (strlen($new) < 6)                        $err = 'New password must be at least 6 characters.';
  elseif ($new !== $conf)                          $err = 'Confirmation does not match.';
  elseif (password_verify($new, $u['password']))   $err = 'New password must differ from the current password.';
  else {
    db()->prepare("UPDATE users SET password=?, password_changed_at=NOW() WHERE id=?")
       ->execute([password_hash($new, PASSWORD_DEFAULT), $u['id']]);

    if ($forced) {
      // Complete the deferred login
      unset($_SESSION['_pw_expired_uid']);
      $_SESSION['uid']  = $u['id'];
      $_SESSION['name'] = $u['name'];
      $_SESSION['role'] = $u['role'];
      db()->prepare("UPDATE users SET last_login=NOW() WHERE id=?")->execute([$u['id']]);
      logActivity('login (post-expiry change)');
      flash('success','Password updated. You are now signed in.');
      redirect(BASE_URL.'pages/dashboard.php');
    }

    logActivity('password_change');
    flash('success','Password updated.');
    redirect(BASE_URL.'pages/dashboard.php');
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Change Password &mdash; <?= esc(setting('pharmacy_name','PharmaPOS')) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:grid;place-items:center;background:linear-gradient(145deg,#0f172a 0%,#134e4a 60%,#0891b2 100%);padding:20px}
.box{background:#fff;border-radius:14px;padding:36px 38px;width:100%;max-width:440px;box-shadow:0 20px 50px rgba(0,0,0,.3)}
.icn{width:60px;height:60px;margin:0 auto 14px;background:linear-gradient(135deg,#f59e0b,#dc2626);border-radius:14px;display:grid;place-items:center;color:#fff;font-size:24px}
h1{font-size:22px;font-weight:800;color:#0f172a;text-align:center;margin-bottom:6px}
.sub{font-size:13.5px;color:#64748b;text-align:center;margin-bottom:8px}
.warn{background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:10px 14px;border-radius:9px;font-size:13px;margin:18px 0;display:flex;gap:10px;align-items:flex-start}
.err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:9px;padding:11px 14px;font-size:13.5px;margin-bottom:14px;display:flex;gap:9px;align-items:center}
.fg{margin-bottom:16px}
label{display:block;font-size:12.5px;font-weight:700;color:#334155;margin-bottom:6px}
input{width:100%;padding:11px 13px;border:1.5px solid #e2e8f0;border-radius:9px;font-family:inherit;font-size:14px;outline:none;transition:border .15s,box-shadow .15s}
input:focus{border-color:#0d9488;box-shadow:0 0 0 3px rgba(13,148,136,.15)}
.btn{width:100%;padding:13px;background:linear-gradient(135deg,#0d9488,#0891b2);color:#fff;border:none;border-radius:9px;font-family:inherit;font-size:14.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:6px}
.btn:hover{opacity:.9}
.foot{text-align:center;margin-top:14px;font-size:12.5px;color:#64748b}
.foot a{color:#0d9488;text-decoration:none;font-weight:600}
.policy{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px 13px;font-size:12px;color:#475569;margin-top:14px;line-height:1.7}
.policy strong{color:#0f172a}
</style>
</head>
<body>
<div class="box">
  <div class="icn"><i class="fa-solid <?= $forced?'fa-triangle-exclamation':'fa-key' ?>"></i></div>
  <h1><?= $forced?'Password Expired':'Change Password' ?></h1>
  <p class="sub"><?= $forced?'You must set a new password to continue.':'Update the password for '.esc($u['username']).'.' ?></p>

  <?php if ($forced): ?>
  <div class="warn">
    <i class="fa-solid fa-circle-info" style="margin-top:2px"></i>
    <div>Passwords for the <strong><?= esc(ucfirst($u['role'])) ?></strong> role expire every <strong><?= $days ?> day<?= $days===1?'':'s' ?></strong>. Yours has reached that limit.</div>
  </div>
  <?php endif; ?>

  <?php if ($err): ?><div class="err"><i class="fa-solid fa-circle-xmark"></i><?= esc($err) ?></div><?php endif; ?>

  <form method="POST">
    <div class="fg">
      <label>Current Password</label>
      <input type="password" name="current_password" required autofocus>
    </div>
    <div class="fg">
      <label>New Password (min 6 characters)</label>
      <input type="password" name="new_password" required minlength="6">
    </div>
    <div class="fg">
      <label>Confirm New Password</label>
      <input type="password" name="confirm_password" required minlength="6">
    </div>
    <button class="btn" type="submit"><i class="fa-solid fa-check"></i> Update Password</button>
  </form>

  <div class="policy">
    <strong>Password lifetime by role</strong><br>
    Admin: 1 day &nbsp;&middot;&nbsp; Pharmacist: 3 days &nbsp;&middot;&nbsp; Cashier: 5 days
  </div>

  <div class="foot">
    <?php if ($forced): ?>
      <a href="<?= BASE_URL ?>logout.php">Cancel and sign out</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>pages/dashboard.php">&larr; Back to dashboard</a>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
