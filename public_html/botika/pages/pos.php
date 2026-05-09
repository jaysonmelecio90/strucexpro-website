<?php
require_once '../includes/layout.php';

$db = db();

// ── Process Sale ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['_submit'])) {
  $cart      = json_decode($_POST['cart_json'] ?? '[]', true);
  $discAmt   = (float)($_POST['disc_amount'] ?? 0);
  $discType  = $_POST['disc_type']  ?? 'fixed';
  $discVal   = (float)($_POST['disc_value']  ?? 0);
  $paid      = (float)($_POST['paid_amount'] ?? 0);
  $method    = $_POST['pay_method'] ?? 'cash';
  $custId    = intval($_POST['customer_id'] ?? 0) ?: null;
  $rxId      = intval($_POST['rx_id'] ?? 0) ?: null;
  $ref       = trim($_POST['reference_no'] ?? '');
  $notes     = trim($_POST['notes'] ?? '');

  if (empty($cart)) { flash('error','Cart is empty.'); redirect('pos.php'); }

  try {
    $db->beginTransaction();
    $sub     = array_sum(array_map(fn($i)=>$i['price']*$i['qty'], $cart));
    $taxRate = setting('tax_enabled','0')==='1' ? (float)setting('tax_rate','0') : 0;
    $tax     = $taxRate ? $sub * $taxRate / 100 : 0;
    $total   = max(0, $sub - $discAmt + $tax);
    $change  = max(0, $paid - $total);
    $inv     = nextInvoice();

    $db->prepare("INSERT INTO sales (invoice_no,sale_date,customer_id,prescription_id,user_id,subtotal,discount_type,discount_value,discount_amount,tax_rate,tax_amount,total,paid_amount,change_amount,payment_method,reference_no,notes)
      VALUES (?,CURDATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
      ->execute([$inv,$custId,$rxId,uid(),$sub,$discType,$discVal,$discAmt,$taxRate,$tax,$total,$paid,$change,$method,$ref,$notes]);
    $saleId = $db->lastInsertId();

    $si = $db->prepare("INSERT INTO sale_items (sale_id,product_id,product_name,quantity,unit_price,subtotal) VALUES (?,?,?,?,?,?)");
    $sd = $db->prepare("UPDATE products SET quantity=quantity-? WHERE id=? AND quantity>=?");

    foreach ($cart as $item) {
      $si->execute([$saleId,$item['id'],$item['name'],$item['qty'],$item['price'],$item['price']*$item['qty']]);
      $sd->execute([$item['qty'],$item['id'],$item['qty']]);
      if ($sd->rowCount()===0) throw new \Exception("Insufficient stock for: {$item['name']}");
      logInventory($item['id'],'sale',-$item['qty'],$inv);
    }

    $db->commit();
    logActivity('sale',"Invoice:$inv Total:$total");
    $_SESSION['_receipt'] = $inv;
    flash('success',"Sale complete &mdash; Invoice: $inv | Change: ".money($change));
    redirect('pos.php');
  } catch(\Exception $e) {
    $db->rollBack();
    flash('error','Sale failed: '.$e->getMessage());
  }
}

// ── Load receipt if just sold ─────────────────────────────
$receipt = null;
if (isset($_SESSION['_receipt'])) {
  $s = $db->prepare("SELECT s.*, COALESCE(c.name,'Walk-in') cname FROM sales s LEFT JOIN customers c ON s.customer_id=c.id WHERE s.invoice_no=?");
  $s->execute([$_SESSION['_receipt']]);
  $receipt = $s->fetch();
  if ($receipt) {
    $ri = $db->prepare("SELECT * FROM sale_items WHERE sale_id=?");
    $ri->execute([$receipt['id']]);
    $receipt['items'] = $ri->fetchAll();
  }
  unset($_SESSION['_receipt']);
}

// ── Data ──────────────────────────────────────────────────
$categories = $db->query("SELECT * FROM categories WHERE status='active' ORDER BY name")->fetchAll();
$products   = $db->query(
  "SELECT p.*,c.name cat FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.status='active' ORDER BY p.name"
)->fetchAll();
$customers  = $db->query("SELECT id,name,phone FROM customers ORDER BY name")->fetchAll();
$rxList     = $db->query("SELECT * FROM prescriptions WHERE status='pending' ORDER BY created_at DESC LIMIT 30")->fetchAll();
$curr       = setting('currency_symbol','PHP ');

pageHead('Point of Sale');
sidebar('pages/pos.php');
flashBanner();
?>

<div class="page-hdr" style="margin-bottom:14px">
  <h1><i class="fa-solid fa-cash-register" style="color:var(--primary)"></i> Point of Sale</h1>
  <div class="page-hdr-actions">
    <a href="sales.php" class="btn btn-outline btn-sm"><i class="fa-solid fa-clock-rotate-left"></i> History</a>
    <a href="customers.php" class="btn btn-outline btn-sm"><i class="fa-solid fa-user-plus"></i> Add Customer</a>
  </div>
</div>

<div class="pos-grid">
  <!-- LEFT: Products panel -->
  <div class="pos-left">
    <!-- Toolbar -->
    <div class="pos-toolbar">
      <div class="input-icon" style="flex:1;min-width:180px">
        <i class="ico fa-solid fa-magnifying-glass"></i>
        <input type="text" id="prodSearch" class="form-control" placeholder="Search by name, generic, barcode..." oninput="filterProds()">
      </div>
    </div>
    <!-- Category pills -->
    <div class="card" style="padding:10px 14px">
      <div class="cat-bar" id="catBar">
        <span class="cat-pill on" data-val="all" onclick="setCat('all')">All</span>
        <?php foreach($categories as $c): ?>
        <span class="cat-pill" data-val="<?= $c['id'] ?>" onclick="setCat('<?= $c['id'] ?>')"><?= esc($c['name']) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <!-- Product grid -->
    <div class="prod-grid" id="prodGrid">
      <?php foreach($products as $p):
        $oos = $p['quantity']<=0;
        $ico = $p['requires_rx']?'fa-prescription-bottle-medical':'fa-pills';
      ?>
      <?php $onclick = $oos ? '' : "POS.add({$p['id']},".json_encode($p['name']).",{$p['selling_price']},{$p['quantity']},".(int)$p['requires_rx'].")"; ?>
      <div class="prod-card <?= $oos?'oos':'' ?>"
           data-name="<?= strtolower(esc($p['name'].' '.($p['generic_name']??''))) ?>"
           data-cat="<?= $p['category_id'] ?>"
           onclick="<?= htmlspecialchars($onclick, ENT_QUOTES, 'UTF-8') ?>">
        <?php if($p['requires_rx']): ?><span class="rx-tag">Rx</span><?php endif; ?>
        <?php if($p['is_controlled']): ?><span class="rx-tag" style="right:auto;left:7px;background:#fee2e2;color:#991b1b">S2</span><?php endif; ?>
        <?php if(!empty($p['image'])): ?>
          <img class="pc-img" src="<?= BASE_URL.esc($p['image']) ?>" alt="" loading="lazy">
        <?php else: ?>
          <div class="pc-ico"><i class="fa-solid <?= $ico ?>"></i></div>
        <?php endif; ?>
        <div class="pc-name"><?= esc($p['name']) ?></div>
        <?php if($p['strength']): ?><div class="pc-strength"><?= esc($p['strength'].' '.ucfirst($p['dosage_form'])) ?></div><?php endif; ?>
        <div class="pc-price"><?= money($p['selling_price']) ?></div>
        <div class="pc-stock"><?= $oos?'<span style="color:var(--danger)">Out of stock</span>':"Stock: {$p['quantity']} {$p['unit']}" ?></div>
      </div>
      <?php endforeach; ?>
      <?php if(empty($products)): ?>
      <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--txt-l)">
        <i class="fa-solid fa-box-open" style="font-size:40px;opacity:.3;display:block;margin-bottom:12px"></i>
        No products yet. <a href="products.php">Add products &rarr;</a>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- RIGHT: Cart -->
  <div class="pos-right">
    <div class="cart-hdr">
      <span class="cart-hdr-title"><i class="fa-solid fa-cart-shopping" style="color:var(--primary)"></i> Cart</span>
      <button class="btn btn-ghost btn-sm" onclick="POS.clear()"><i class="fa-solid fa-trash"></i></button>
    </div>

    <!-- Customer selector -->
    <div class="cart-customer">
      <select class="form-select" id="cartCust" style="font-size:13px">
        <option value="">Walk-in Customer</option>
        <?php foreach($customers as $c): ?>
        <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?><?= $c['phone']?" - {$c['phone']}":'' ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Empty state -->
    <div id="cartEmpty" class="cart-empty-state" style="display:flex">
      <i class="fa-solid fa-cart-shopping"></i>
      <div style="text-align:center">
        <div style="font-weight:700;color:var(--txt-m)">Cart is empty</div>
        <div style="font-size:12px;color:var(--txt-l);margin-top:4px">Tap a product to add it</div>
      </div>
    </div>

    <!-- Cart items -->
    <div id="cartList" class="cart-list"></div>

    <!-- Discount -->
    <div style="padding:8px 14px;border-top:1px solid var(--border)">
      <div style="display:flex;gap:7px;align-items:center">
        <select id="discType" class="form-select" style="width:85px;font-size:12.5px;padding:7px 8px">
          <option value="fixed">Fixed</option>
          <option value="percent">%</option>
        </select>
        <input type="number" id="discVal" class="form-control" style="font-size:13px" placeholder="Discount..." min="0" step="0.01">
        <button class="btn btn-outline btn-sm" onclick="POS.applyDiscount()">Apply</button>
      </div>
    </div>

    <!-- Summary -->
    <div class="cart-summary">
      <div class="cs-row"><span>Subtotal</span><span id="cartSub"><?= money(0) ?></span></div>
      <div class="cs-row"><span>Discount</span><span id="cartDisc" style="color:var(--danger)">&minus;<?= money(0) ?></span></div>
      <div class="cs-row"><span>Tax</span><span id="cartTax"><?= money(0) ?></span></div>
      <div class="cs-row total"><span>TOTAL</span><span id="cartTotal"><?= money(0) ?></span></div>
    </div>

    <!-- Checkout button -->
    <div class="cart-actions">
      <button class="btn btn-primary btn-xl btn-block" onclick="POS.checkout()">
        <i class="fa-solid fa-credit-card"></i> Proceed to Checkout
      </button>
    </div>
  </div>
</div>

<!-- Checkout Modal -->
<div class="modal-bg" id="checkoutModal">
  <div class="modal modal-lg">
    <div class="modal-hdr">
      <h3 class="modal-title"><i class="fa-solid fa-credit-card"></i> Process Payment</h3>
      <button class="modal-close" onclick="closeModal('checkoutModal')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form method="POST">
      <input type="hidden" name="_submit" value="1">
      <input type="hidden" name="cart_json"    id="_cartJson">
      <input type="hidden" name="disc_amount"  id="_discAmt">
      <input type="hidden" name="disc_type"    id="_discType">
      <input type="hidden" name="disc_value"   id="_discVal2">
      <input type="hidden" name="total_hidden" id="_total">
      <div class="modal-body">
        <div class="checkout-total-box">
          <div class="ct-label">Amount Due</div>
          <div class="ct-value" id="coTotal"><?= money(0) ?></div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Customer</label>
            <select name="customer_id" id="coCustomer" class="form-select">
              <option value="">Walk-in</option>
              <?php foreach($customers as $c): ?>
                <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Payment Method</label>
            <select name="pay_method" id="coMethod" class="form-select">
              <option value="cash">Cash</option>
              <option value="gcash">GCash</option>
              <option value="maya">Maya</option>
              <option value="card">Card</option>
              <option value="philhealth">PhilHealth</option>
              <option value="credit">Credit / Utang</option>
            </select>
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Amount Paid <span class="req">*</span></label>
            <input type="number" name="paid_amount" id="coPaid" class="form-control" step="0.01" min="0" placeholder="0.00" oninput="POS.calcChange()" required>
            <div class="quick-pay mt-2">
              <button type="button" class="qp-btn" onclick="POS.quickPay(50)">50</button>
              <button type="button" class="qp-btn" onclick="POS.quickPay(100)">100</button>
              <button type="button" class="qp-btn" onclick="POS.quickPay(200)">200</button>
              <button type="button" class="qp-btn" onclick="POS.quickPay(500)">500</button>
              <button type="button" class="qp-btn" onclick="POS.quickPay(1000)">1000</button>
              <button type="button" class="qp-btn exact" onclick="POS.quickPay('exact')">Exact</button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Change</label>
            <div class="change-display" id="coChange" style="color:var(--txt-m)"><?= money(0) ?></div>
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Prescription (if any)</label>
            <select name="rx_id" class="form-select">
              <option value="">None</option>
              <?php foreach($rxList as $rx): ?>
                <option value="<?= $rx['id'] ?>"><?= esc($rx['rx_number']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Reference / Auth Code</label>
            <input type="text" name="reference_no" class="form-control" placeholder="GCash ref, card auth...">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Notes</label>
          <input type="text" name="notes" class="form-control" placeholder="Optional notes...">
        </div>
      </div>
      <div class="modal-ftr">
        <button type="button" class="btn btn-outline" onclick="closeModal('checkoutModal')">Cancel</button>
        <button type="submit" class="btn btn-success btn-lg"><i class="fa-solid fa-check-circle"></i> Complete Sale</button>
      </div>
    </form>
  </div>
</div>

<!-- Receipt Modal -->
<?php if($receipt): ?>
<script>document.addEventListener('DOMContentLoaded',()=>openModal('receiptModal'));</script>
<div class="modal-bg open" id="receiptModal">
  <div class="modal">
    <div class="modal-hdr">
      <h3 class="modal-title"><i class="fa-solid fa-receipt" style="color:var(--success)"></i> Sale Complete!</h3>
      <button class="modal-close" onclick="closeModal('receiptModal')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body" id="receiptHtml">
      <div class="receipt">
        <div class="rcp-hdr">
          <strong style="font-size:16px"><?= esc(setting('pharmacy_name')) ?></strong><br>
          <?= esc(setting('address')) ?><br>
          Tel: <?= esc(setting('phone')) ?> | TIN: <?= esc(setting('tin')) ?>
        </div>
        <div class="rcp-row"><span>Invoice:</span><strong><?= esc($receipt['invoice_no']) ?></strong></div>
        <div class="rcp-row"><span>Date:</span><span><?= date('M d, Y H:i A',strtotime($receipt['created_at'])) ?></span></div>
        <div class="rcp-row"><span>Customer:</span><span><?= esc($receipt['cname']) ?></span></div>
        <div class="rcp-row"><span>Cashier:</span><span><?= esc($_SESSION['name']) ?></span></div>
        <hr style="border:1px dashed #ccc;margin:10px 0">
        <?php foreach($receipt['items'] as $item): ?>
        <div class="rcp-row">
          <span><?= esc($item['product_name']) ?> x<?= $item['quantity'] ?></span>
          <span><?= money($item['subtotal']) ?></span>
        </div>
        <?php endforeach; ?>
        <hr style="border:1px dashed #ccc;margin:10px 0">
        <div class="rcp-row"><span>Subtotal</span><span><?= money($receipt['subtotal']) ?></span></div>
        <?php if($receipt['discount_amount']>0): ?>
        <div class="rcp-row"><span>Discount</span><span>&minus;<?= money($receipt['discount_amount']) ?></span></div>
        <?php endif; ?>
        <?php if($receipt['tax_amount']>0): ?>
        <div class="rcp-row"><span>Tax (<?= $receipt['tax_rate'] ?>%)</span><span><?= money($receipt['tax_amount']) ?></span></div>
        <?php endif; ?>
        <div class="rcp-total"><span>TOTAL</span><span><?= money($receipt['total']) ?></span></div>
        <div class="rcp-row" style="margin-top:8px"><span>Paid</span><span><?= money($receipt['paid_amount']) ?></span></div>
        <div class="rcp-row"><span>Change</span><span><?= money($receipt['change_amount']) ?></span></div>
        <div class="rcp-row"><span>Method</span><span><?= ucfirst($receipt['payment_method']) ?></span></div>
        <div class="rcp-ftr"><?= esc(setting('receipt_footer')) ?></div>
      </div>
    </div>
    <div class="modal-ftr">
      <button class="btn btn-outline" onclick="closeModal('receiptModal')">Close</button>
      <button class="btn btn-primary" onclick="printReceipt()"><i class="fa-solid fa-print"></i> Print Receipt</button>
      <a href="pos.php" class="btn btn-success"><i class="fa-solid fa-plus"></i> New Sale</a>
    </div>
  </div>
</div>
<?php endif; ?>

<?php pageEnd(); ?>
