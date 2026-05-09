<?php
// includes/layout.php
require_once __DIR__.'/../config.php';
auth();

function pageHead(string $title): void {
  $appName = setting('pharmacy_name','PharmaPOS');
  $base    = BASE_URL;
  echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{$title} &mdash; {$appName}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<link href="{$base}assets/css/style.css" rel="stylesheet">
</head>
<body>
HTML;
}

function sidebar(string $active = ''): void {
  $appName = setting('pharmacy_name','PharmaPOS');
  $base    = BASE_URL;
  $uname   = esc($_SESSION['name'] ?? '');
  $urole   = ucfirst($_SESSION['role'] ?? '');
  $av      = strtoupper(mb_substr($uname,0,2));
  $role    = $_SESSION['role'] ?? '';

  // Password expiry banner (top of content area)
  $pwBanner = '';
  if (uid()) {
    $us = db()->prepare("SELECT role,password_changed_at,created_at FROM users WHERE id=?");
    $us->execute([uid()]);
    if ($cur = $us->fetch()) {
      $exp  = passwordExpiryAt($cur);
      $left = $exp - time();
      $days = passwordExpiryDays($cur['role']);
      if ($left > 0 && $left <= 86400) {
        $hrs = max(1, (int)ceil($left / 3600));
        $pwBanner = "<div class='alert alert-warning'><i class='fa-solid fa-key'></i>Your password expires in <strong>{$hrs} hour".($hrs===1?'':'s')."</strong> (".$days."-day limit for ".esc(ucfirst($cur['role']))."). <a href='{$base}change-password.php' style='color:inherit;text-decoration:underline;font-weight:700;margin-left:6px'>Change now</a></div>";
      }
    }
  }

  $nav = [
    ['Dashboard',    'fa-gauge',               'pages/dashboard.php', ['admin','pharmacist','cashier']],
    ['Point of Sale','fa-cash-register',        'pages/pos.php',       ['admin','pharmacist','cashier']],
    ['─'],
    ['Products',     'fa-pills',                'pages/products.php',  ['admin','pharmacist']],
    ['Inventory',    'fa-boxes-stacked',        'pages/inventory.php', ['admin','pharmacist']],
    ['Purchases',    'fa-cart-flatbed',         'pages/purchases.php', ['admin','pharmacist']],
    ['─'],
    ['Customers',    'fa-users',                'pages/customers.php', ['admin','pharmacist','cashier']],
    ['Prescriptions','fa-file-prescription',    'pages/prescriptions.php',['admin','pharmacist','cashier']],
    ['Sales History','fa-receipt',              'pages/sales.php',     ['admin','pharmacist','cashier']],
    ['─'],
    ['Reports',      'fa-chart-pie',            'pages/reports.php',   ['admin','pharmacist']],
    ['Suppliers',    'fa-truck',                'pages/suppliers.php', ['admin','pharmacist']],
    ['─'],
    ['Users',        'fa-user-gear',            'pages/users.php',     ['admin']],
    ['Settings',     'fa-gear',                 'pages/settings.php',  ['admin']],
  ];

  $items = '';
  foreach ($nav as $n) {
    if ($n[0] === '─') { $items .= "<div class='sb-section'>─────</div>"; continue; }
    if (!in_array($role, $n[3])) continue;
    $href  = $base . $n[2];
    $cls   = (strpos($active, $n[2]) !== false) ? ' active' : '';
    $lbl   = esc($n[0]); $ico = $n[1];
    $items .= "<a href='{$href}' class='nav-link{$cls}'><span class='nav-icon'><i class='fa-solid fa-{$ico}'></i></span>{$lbl}</a>";
  }

  echo <<<HTML
<div class="layout">
<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <div class="sb-logo">Rx</div>
    <div><div class="sb-title">{$appName}</div><div class="sb-sub">Pharmacy POS v2</div></div>
  </div>
  <nav class="sb-nav">{$items}</nav>
  <div class="sb-footer">
    <div class="sb-avatar">{$av}</div>
    <div style="flex:1;min-width:0"><span class="sb-uname">{$uname}</span><span class="sb-urole">{$urole}</span></div>
    <a href="{$base}logout.php" class="sb-logout" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
  </div>
</aside>
<div class="main">
  <header class="topbar">
    <button class="topbar-menu" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
    <div class="topbar-title" id="pageTitle">{$appName}</div>
    <div class="topbar-right">
      <div class="clock-pill" id="clock"></div>
      <a href="{$base}logout.php" class="btn btn-ghost btn-sm"><i class="fa-solid fa-right-from-bracket"></i></a>
    </div>
  </header>
  <div class="content">
{$pwBanner}
HTML;
}

function flashBanner(): void {
  $f = popFlash();
  if (!$f) return;
  $t = $f['type'];
  $m = esc($f['msg']);
  $icon = match($t) {
    'success' => 'fa-circle-check',
    'error'   => 'fa-circle-xmark',
    'warning' => 'fa-triangle-exclamation',
    default   => 'fa-circle-info',
  };
  echo "<div class='alert alert-{$t}'><i class='fa-solid {$icon}'></i>{$m}</div>";
}

function pageEnd(): void {
  $base = BASE_URL;
  $sym  = esc(setting('currency_symbol','PHP '));
  $tax  = esc(setting('tax_rate','0'));
  echo <<<HTML
  </div></div></div>
<input type="hidden" id="_sym" value="{$sym}">
<input type="hidden" id="_tax" value="{$tax}">
<script src="{$base}assets/js/app.js"></script>
</body></html>
HTML;
}
