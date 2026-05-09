<?php
require_once '../includes/layout.php';
requireRole('admin');
$db=db();

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['_save'])){
  $fields=['pharmacy_name','tagline','address','phone','email','tin','currency_symbol','currency_code','tax_enabled','tax_rate','receipt_header','receipt_footer','low_stock_days','expiry_alert_days','invoice_prefix','po_prefix','rx_prefix','allow_negative_stock','loyalty_enabled'];
  foreach($fields as $f){
    $v=trim($_POST[$f]??'');
    $db->prepare("INSERT INTO settings (skey,svalue) VALUES (?,?) ON DUPLICATE KEY UPDATE svalue=?")->execute([$f,$v,$v]);
  }
  // Password change
  if(!empty($_POST['new_pw']) && !empty($_POST['cur_pw'])){
    $u=$db->prepare("SELECT password FROM users WHERE id=?");$u->execute([uid()]);
    if(password_verify($_POST['cur_pw'],$u->fetchColumn())){
      $db->prepare("UPDATE users SET password=?, password_changed_at=NOW() WHERE id=?")->execute([password_hash($_POST['new_pw'],PASSWORD_DEFAULT),uid()]);
      flash('success','Password changed.');
    } else {flash('error','Current password incorrect.');}
  }
  flash('success','Settings saved.');
  redirect('settings.php');
}

$s=[];
foreach($db->query("SELECT skey,svalue FROM settings") as $r) $s[$r['skey']]=$r['svalue'];
$v=fn($k,$d='')=>esc($s[$k]??$d);

pageHead('Settings'); sidebar('pages/settings.php'); flashBanner();
?>
<div class="page-hdr"><h1>Settings</h1><p>Configure your pharmacy system</p></div>

<div class="tabs" data-tabs>
  <button class="tab-btn on" data-tab="s-general">General</button>
  <button class="tab-btn" data-tab="s-billing">Billing &amp; Tax</button>
  <button class="tab-btn" data-tab="s-alerts">Alerts</button>
  <button class="tab-btn" data-tab="s-account">My Account</button>
</div>

<form method="POST">
  <input type="hidden" name="_save" value="1">

  <!-- General -->
  <div id="s-general" class="tab-pane on">
    <div class="card card-body">
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Pharmacy Name</label><input type="text" name="pharmacy_name" class="form-control" value="<?=$v('pharmacy_name','PharmaCare Plus')?>"></div>
        <div class="form-group"><label class="form-label">Tagline</label><input type="text" name="tagline" class="form-control" value="<?=$v('tagline')?>"></div>
        <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?=$v('phone')?>"></div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?=$v('email')?>"></div>
        <div class="form-group"><label class="form-label">TIN</label><input type="text" name="tin" class="form-control" value="<?=$v('tin')?>"></div>
      </div>
      <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control"><?=$v('address')?></textarea></div>
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Receipt Header</label><input type="text" name="receipt_header" class="form-control" value="<?=$v('receipt_header')?>"></div>
        <div class="form-group"><label class="form-label">Receipt Footer</label><input type="text" name="receipt_footer" class="form-control" value="<?=$v('receipt_footer')?>"></div>
      </div>
    </div>
  </div>

  <!-- Billing -->
  <div id="s-billing" class="tab-pane">
    <div class="card card-body">
      <div class="grid-3">
        <div class="form-group"><label class="form-label">Currency Symbol</label><input type="text" name="currency_symbol" class="form-control" value="<?=$v('currency_symbol','PHP ')?>"></div>
        <div class="form-group"><label class="form-label">Currency Code</label><input type="text" name="currency_code" class="form-control" value="<?=$v('currency_code','PHP')?>"></div>
        <div class="form-group"><label class="form-label">Invoice Prefix</label><input type="text" name="invoice_prefix" class="form-control" value="<?=$v('invoice_prefix','INV')?>"></div>
        <div class="form-group"><label class="form-label">PO Prefix</label><input type="text" name="po_prefix" class="form-control" value="<?=$v('po_prefix','PO')?>"></div>
        <div class="form-group"><label class="form-label">Prescription Prefix</label><input type="text" name="rx_prefix" class="form-control" value="<?=$v('rx_prefix','RX')?>"></div>
      </div>
      <div class="grid-2 mt-3">
        <div class="form-group">
          <label class="form-label">Enable Tax (VAT)</label>
          <select name="tax_enabled" class="form-select">
            <option value="0" <?=$v('tax_enabled')==='0'?'selected':''?>>No (Tax-exempt)</option>
            <option value="1" <?=$v('tax_enabled')==='1'?'selected':''?>>Yes &mdash; Add VAT to sales</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Tax Rate (%)</label><input type="number" name="tax_rate" class="form-control" step="0.01" value="<?=$v('tax_rate','12')?>"></div>
        <div class="form-group">
          <label class="form-label">Allow Negative Stock</label>
          <select name="allow_negative_stock" class="form-select">
            <option value="0" <?=$v('allow_negative_stock')==='0'?'selected':''?>>No &mdash; Block sale if out of stock</option>
            <option value="1" <?=$v('allow_negative_stock')==='1'?'selected':''?>>Yes &mdash; Allow overselling</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Loyalty Points</label>
          <select name="loyalty_enabled" class="form-select">
            <option value="0">Disabled</option>
            <option value="1" <?=$v('loyalty_enabled')==='1'?'selected':''?>>Enabled</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <!-- Alerts -->
  <div id="s-alerts" class="tab-pane">
    <div class="card card-body">
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Low Stock Alert (days of supply)</label><input type="number" name="low_stock_days" class="form-control" value="<?=$v('low_stock_days','10')?>"><div class="form-hint">Alert when stock is below this level</div></div>
        <div class="form-group"><label class="form-label">Expiry Alert (days before)</label><input type="number" name="expiry_alert_days" class="form-control" value="<?=$v('expiry_alert_days','30')?>"><div class="form-hint">Show warning N days before expiry</div></div>
      </div>
    </div>
  </div>

  <!-- Account -->
  <div id="s-account" class="tab-pane">
    <div class="card card-body">
      <p class="txt-m mb-3">Change your login password below. Leave blank to keep current.</p>
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Current Password</label><input type="password" name="cur_pw" class="form-control"></div>
        <div class="form-group"><label class="form-label">New Password</label><input type="password" name="new_pw" class="form-control"></div>
      </div>
    </div>
  </div>

  <div class="mt-3">
    <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Save All Settings</button>
  </div>
</form>
<?php pageEnd(); ?>
