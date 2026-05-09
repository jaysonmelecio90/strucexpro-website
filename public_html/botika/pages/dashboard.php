<?php
require_once '../includes/layout.php';

$db    = db();
$today = date('Y-m-d');
$month = date('Y-m');

// ── Stats ─────────────────────────────────────────────────
$todayRev  = $db->query("SELECT COALESCE(SUM(total),0) FROM sales WHERE sale_date='$today' AND status='completed'")->fetchColumn();
$todayTxn  = $db->query("SELECT COUNT(*) FROM sales WHERE sale_date='$today' AND status='completed'")->fetchColumn();
$monthRev  = $db->query("SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE_FORMAT(sale_date,'%Y-%m')='$month' AND status='completed'")->fetchColumn();
$totalProd = $db->query("SELECT COUNT(*) FROM products WHERE status='active'")->fetchColumn();
$lowStock  = $db->query("SELECT COUNT(*) FROM products WHERE quantity<=min_quantity AND status='active'")->fetchColumn();
$expiring  = $db->query("SELECT COUNT(*) FROM product_batches WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 30 DAY) AND quantity>0")->fetchColumn();
$totalRx   = $db->query("SELECT COUNT(*) FROM prescriptions WHERE DATE_FORMAT(created_at,'%Y-%m')='$month'")->fetchColumn();
$pendingPO = $db->query("SELECT COUNT(*) FROM purchases WHERE status IN('draft','ordered')")->fetchColumn();

// ── Chart data (last 7 days) ──────────────────────────────
$chart = $db->query(
  "SELECT DATE(sale_date) AS d, COALESCE(SUM(total),0) AS rev
   FROM sales WHERE sale_date >= DATE_SUB(CURDATE(),INTERVAL 6 DAY) AND status='completed'
   GROUP BY DATE(sale_date) ORDER BY d"
)->fetchAll();
$chartLabels = []; $chartVals = [];
for($i=6;$i>=0;$i--) { $chartLabels[] = date('M d',strtotime("-$i days")); $chartVals[] = 0; }
foreach($chart as $r) {
  $idx = array_search(date('M d',strtotime($r['d'])), $chartLabels);
  if ($idx !== false) $chartVals[$idx] = (float)$r['rev'];
}

// ── Recent sales ──────────────────────────────────────────
$recent = $db->query(
  "SELECT s.invoice_no, COALESCE(c.name,'Walk-in') cname, s.total, s.payment_method, s.status, s.created_at
   FROM sales s LEFT JOIN customers c ON s.customer_id=c.id ORDER BY s.created_at DESC LIMIT 8"
)->fetchAll();

// ── Low stock ─────────────────────────────────────────────
$lowStockList = $db->query(
  "SELECT p.name, p.quantity, p.min_quantity, p.unit, c.name cat
   FROM products p LEFT JOIN categories c ON p.category_id=c.id
   WHERE p.quantity<=p.min_quantity AND p.status='active' ORDER BY p.quantity ASC LIMIT 8"
)->fetchAll();

// ── Expiring ──────────────────────────────────────────────
$expiryList = $db->query(
  "SELECT p.name, pb.batch_no, pb.expiry_date, pb.quantity
   FROM product_batches pb JOIN products p ON pb.product_id=p.id
   WHERE pb.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 30 DAY)
   AND pb.quantity>0 ORDER BY pb.expiry_date LIMIT 6"
)->fetchAll();

// ── Top products today ────────────────────────────────────
$topToday = $db->query(
  "SELECT si.product_name, SUM(si.quantity) qty FROM sale_items si
   JOIN sales s ON si.sale_id=s.id WHERE s.sale_date='$today' AND s.status='completed'
   GROUP BY si.product_name ORDER BY qty DESC LIMIT 5"
)->fetchAll();

pageHead('Dashboard');
sidebar('pages/dashboard.php');
flashBanner();
?>

<div class="page-hdr">
  <div>
    <h1>Dashboard</h1>
    <p>Good <?= (int)date('H')<12?'morning':(date('H')<17?'afternoon':'evening') ?>, <?= esc(explode(' ',$_SESSION['name'])[0]) ?>! Today is <?= date('l, F j, Y') ?>.</p>
  </div>
  <div class="page-hdr-actions">
    <a href="pos.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-cash-register"></i> New Sale</a>
  </div>
</div>

<!-- Stats -->
<div class="stats-row">
  <div class="stat">
    <div class="stat-ico ico-teal"><i class="fa-solid fa-peso-sign"></i></div>
    <div>
      <div class="stat-val"><?= money($todayRev) ?></div>
      <div class="stat-lbl">Today's Revenue</div>
      <div class="stat-note up"><i class="fa-solid fa-receipt"></i> <?= $todayTxn ?> transactions</div>
    </div>
  </div>
  <div class="stat">
    <div class="stat-ico ico-blue"><i class="fa-solid fa-chart-line"></i></div>
    <div>
      <div class="stat-val"><?= money($monthRev) ?></div>
      <div class="stat-lbl">Month Revenue</div>
      <div class="stat-note muted"><?= date('F Y') ?></div>
    </div>
  </div>
  <div class="stat">
    <div class="stat-ico ico-green"><i class="fa-solid fa-pills"></i></div>
    <div>
      <div class="stat-val"><?= number_format($totalProd) ?></div>
      <div class="stat-lbl">Active Products</div>
      <div class="stat-note <?= $lowStock>0?'down':'up' ?>"><i class="fa-solid fa-triangle-exclamation"></i> <?= $lowStock ?> low stock</div>
    </div>
  </div>
  <div class="stat">
    <div class="stat-ico ico-<?= $expiring>0?'red':'amber' ?>"><i class="fa-solid fa-calendar-xmark"></i></div>
    <div>
      <div class="stat-val"><?= $expiring ?></div>
      <div class="stat-lbl">Expiring (30 days)</div>
      <div class="stat-note <?= $expiring>0?'down':'up' ?>"><?= $expiring>0?'Needs attention':'All clear' ?></div>
    </div>
  </div>
  <div class="stat">
    <div class="stat-ico ico-purple"><i class="fa-solid fa-file-prescription"></i></div>
    <div>
      <div class="stat-val"><?= $totalRx ?></div>
      <div class="stat-lbl">Prescriptions (month)</div>
      <div class="stat-note muted">Active RX records</div>
    </div>
  </div>
  <div class="stat">
    <div class="stat-ico ico-cyan"><i class="fa-solid fa-cart-flatbed"></i></div>
    <div>
      <div class="stat-val"><?= $pendingPO ?></div>
      <div class="stat-lbl">Pending PO</div>
      <div class="stat-note <?= $pendingPO>0?'down':'muted' ?>">
        <?= $pendingPO>0?"<a href='purchases.php' style='color:inherit'>View orders &rarr;</a>":'No pending orders' ?>
      </div>
    </div>
  </div>
</div>

<!-- Grid -->
<div style="display:grid;grid-template-columns:2fr 1fr;gap:18px;margin-bottom:18px">
  <!-- Chart -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="fa-solid fa-chart-area" style="color:var(--primary)"></i> Revenue &mdash; Last 7 Days</span>
    </div>
    <div class="card-body">
      <canvas id="revenueChart" height="110"></canvas>
    </div>
  </div>
  <!-- Top Products Today -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="fa-solid fa-fire" style="color:var(--warning)"></i> Top Sold Today</span>
    </div>
    <div class="card-body" style="padding:14px">
      <?php if(empty($topToday)): ?>
        <div class="txt-c txt-m" style="padding:20px">No sales yet today</div>
      <?php else: ?>
        <?php foreach($topToday as $t): ?>
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
          <span class="fw7" style="font-size:13px"><?= esc($t['product_name']) ?></span>
          <span class="badge b-primary"><?= $t['qty'] ?> sold</span>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
  <!-- Recent Sales -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="fa-solid fa-receipt" style="color:var(--primary)"></i> Recent Transactions</span>
      <a href="sales.php" class="btn btn-sm btn-ghost">View All &rarr;</a>
    </div>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>Invoice</th><th>Customer</th><th>Total</th><th>Method</th><th>Status</th></tr></thead>
        <tbody>
        <?php if(empty($recent)): ?>
          <tr><td colspan="5" class="txt-c txt-m" style="padding:30px">No transactions yet</td></tr>
        <?php else: ?>
          <?php foreach($recent as $r): ?>
          <tr>
            <td><span class="fw7" style="color:var(--primary)"><?= esc($r['invoice_no']) ?></span></td>
            <td><?= esc($r['cname']) ?></td>
            <td class="fw7"><?= money($r['total']) ?></td>
            <td><span class="badge b-info"><?= ucfirst($r['payment_method']) ?></span></td>
            <td>
              <?php $bc=$r['status']==='completed'?'b-success':($r['status']==='void'?'b-danger':'b-warning'); ?>
              <span class="badge <?= $bc ?>"><?= ucfirst($r['status']) ?></span>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right col: Low stock + Expiring -->
  <div style="display:flex;flex-direction:column;gap:18px">
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-triangle-exclamation" style="color:var(--warning)"></i> Low Stock Alert</span>
        <a href="inventory.php" class="btn btn-sm btn-ghost">Manage &rarr;</a>
      </div>
      <div class="tbl-wrap">
        <table class="tbl">
          <thead><tr><th>Product</th><th>Stock</th><th>Min</th></tr></thead>
          <tbody>
          <?php if(empty($lowStockList)): ?>
            <tr><td colspan="3" class="txt-c txt-m" style="padding:22px">All stock levels healthy</td></tr>
          <?php else: ?>
            <?php foreach($lowStockList as $p): $pct=min(100,$p['quantity']*100/max(1,$p['min_quantity'])); ?>
            <tr>
              <td class="fw7"><?= esc($p['name']) ?><br><span class="txt-m txt-xs"><?= esc($p['cat']??'') ?></span></td>
              <td>
                <span style="font-size:16px;font-weight:800;color:<?= $p['quantity']<=0?'var(--danger)':'var(--warning)' ?>"><?= $p['quantity'] ?></span>
                <span class="txt-m"> <?= esc($p['unit']) ?></span>
                <div class="stock-bar"><div class="stock-fill" style="width:<?= $pct ?>%;background:<?= $pct<30?'var(--danger)':'var(--warning)' ?>"></div></div>
              </td>
              <td class="txt-m"><?= $p['min_quantity'] ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php if(!empty($expiryList)): ?>
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-calendar-xmark" style="color:var(--danger)"></i> Expiring Soon</span>
      </div>
      <div class="tbl-wrap">
        <table class="tbl">
          <thead><tr><th>Product</th><th>Batch</th><th>Expires</th></tr></thead>
          <tbody>
          <?php foreach($expiryList as $e):
            $days = (strtotime($e['expiry_date'])-strtotime('today'))/86400; ?>
          <tr>
            <td class="fw7"><?= esc($e['name']) ?></td>
            <td class="txt-m"><?= esc($e['batch_no']??'-') ?></td>
            <td><span class="badge <?= $days<=7?'b-danger':'b-warning' ?>"><?= $days<=0?'EXPIRED':((int)$days).'d' ?></span></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
new Chart(document.getElementById('revenueChart'), {
  type:'line',
  data:{
    labels: <?= json_encode($chartLabels) ?>,
    datasets:[{
      label:'Revenue',
      data: <?= json_encode($chartVals) ?>,
      borderColor:'#0d9488',fill:true,
      backgroundColor:'rgba(13,148,136,.08)',
      tension:.4,pointBackgroundColor:'#0d9488',pointRadius:4,pointHoverRadius:6
    }]
  },
  options:{
    responsive:true,plugins:{legend:{display:false}},
    scales:{
      y:{grid:{color:'#f1f5f9'},ticks:{callback:v=>'PHP '+v.toLocaleString()}},
      x:{grid:{display:false}}
    }
  }
});
</script>
<?php pageEnd(); ?>
