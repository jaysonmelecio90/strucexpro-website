<?php
/* reports.php */
require_once '../includes/layout.php';
requireRole('admin','pharmacist');
$db=db();

$start=$_GET['start']??date('Y-m-01');
$end  =$_GET['end']  ??date('Y-m-d');

$ss=$db->prepare("SELECT COUNT(*) cnt, COALESCE(SUM(total),0) rev, COALESCE(SUM(discount_amount),0) disc, COALESCE(SUM(tax_amount),0) tax FROM sales WHERE status='completed' AND sale_date BETWEEN ? AND ?");
$ss->execute([$start,$end]); $summary=$ss->fetch();

$vs=$db->prepare("SELECT COUNT(*) FROM sales WHERE status='void' AND sale_date BETWEEN ? AND ?");
$vs->execute([$start,$end]); $voids=(int)$vs->fetchColumn();

$tps=$db->prepare("SELECT si.product_name, SUM(si.quantity) qty, SUM(si.subtotal) rev FROM sale_items si JOIN sales s ON si.sale_id=s.id WHERE s.status='completed' AND s.sale_date BETWEEN ? AND ? GROUP BY si.product_name ORDER BY qty DESC LIMIT 10");
$tps->execute([$start,$end]); $topProds=$tps->fetchAll();

$bms=$db->prepare("SELECT payment_method, COUNT(*) cnt, SUM(total) tot FROM sales WHERE status='completed' AND sale_date BETWEEN ? AND ? GROUP BY payment_method");
$bms->execute([$start,$end]); $byMethod=$bms->fetchAll();

$ds=$db->prepare("SELECT sale_date, COUNT(*) txns, SUM(total) rev FROM sales WHERE status='completed' AND sale_date BETWEEN ? AND ? GROUP BY sale_date ORDER BY sale_date DESC");
$ds->execute([$start,$end]); $daily=$ds->fetchAll();

$tcs=$db->prepare("SELECT c.name cat, SUM(si.subtotal) rev FROM sale_items si JOIN sales s ON si.sale_id=s.id JOIN products p ON si.product_id=p.id JOIN categories c ON p.category_id=c.id WHERE s.status='completed' AND s.sale_date BETWEEN ? AND ? GROUP BY c.id ORDER BY rev DESC LIMIT 6");
$tcs->execute([$start,$end]); $topCats=$tcs->fetchAll();

// Chart data
$chartLabels=[]; $chartVals=[];
foreach($daily as $d){ $chartLabels[]=date('M d',strtotime($d['sale_date'])); $chartVals[]=(float)$d['rev']; }
$chartLabels=array_reverse($chartLabels); $chartVals=array_reverse($chartVals);

pageHead('Reports'); sidebar('pages/reports.php'); flashBanner();
?>
<div class="page-hdr">
  <h1>Sales Reports</h1>
</div>
<div class="card" style="padding:14px;margin-bottom:18px">
  <form method="GET" class="filter-bar">
    <input type="date" name="start" class="form-control" value="<?=esc($start)?>" style="width:auto">
    <span class="txt-m">to</span>
    <input type="date" name="end" class="form-control" value="<?=esc($end)?>" style="width:auto">
    <button class="btn btn-primary">Apply</button>
    <a href="reports.php" class="btn btn-outline">Reset</a>
    <span class="txt-m">Showing: <?=date('M d',strtotime($start))?> &ndash; <?=date('M d, Y',strtotime($end))?></span>
  </form>
</div>
<!-- Stats -->
<div class="stats-row" style="grid-template-columns:repeat(5,1fr)">
  <div class="stat"><div class="stat-ico ico-teal"><i class="fa-solid fa-peso-sign"></i></div><div><div class="stat-val"><?=money($summary['rev'])?></div><div class="stat-lbl">Total Revenue</div></div></div>
  <div class="stat"><div class="stat-ico ico-blue"><i class="fa-solid fa-receipt"></i></div><div><div class="stat-val"><?=number_format($summary['cnt'])?></div><div class="stat-lbl">Transactions</div></div></div>
  <div class="stat"><div class="stat-ico ico-amber"><i class="fa-solid fa-tag"></i></div><div><div class="stat-val"><?=money($summary['disc'])?></div><div class="stat-lbl">Discounts Given</div></div></div>
  <div class="stat"><div class="stat-ico ico-green"><i class="fa-solid fa-percent"></i></div><div><div class="stat-val"><?=money($summary['tax'])?></div><div class="stat-lbl">Tax Collected</div></div></div>
  <div class="stat"><div class="stat-ico ico-red"><i class="fa-solid fa-ban"></i></div><div><div class="stat-val"><?=$voids?></div><div class="stat-lbl">Voided Sales</div></div></div>
</div>
<!-- Chart -->
<?php if(!empty($chartLabels)): ?>
<div class="card mb-3" style="margin-bottom:18px">
  <div class="card-header"><span class="card-title"><i class="fa-solid fa-chart-bar" style="color:var(--primary)"></i> Revenue Trend</span></div>
  <div class="card-body"><canvas id="rptChart" height="80"></canvas></div>
</div>
<?php endif; ?>
<div style="display:grid;grid-template-columns:2fr 1fr;gap:18px;margin-bottom:18px">
  <div class="card">
    <div class="card-header"><span class="card-title">Top 10 Products</span></div>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>#</th><th>Product</th><th>Qty Sold</th><th>Revenue</th></tr></thead>
        <tbody>
        <?php if(empty($topProds)): ?>
          <tr><td colspan="4" class="txt-c txt-m" style="padding:20px">No sales in this period</td></tr>
        <?php else: foreach($topProds as $i=>$p): ?>
        <tr><td class="txt-m"><?=$i+1?></td><td class="fw7"><?=esc($p['product_name'])?></td><td><?=number_format($p['qty'])?></td><td class="fw7"><?=money($p['rev'])?></td></tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div style="display:flex;flex-direction:column;gap:18px">
    <div class="card">
      <div class="card-header"><span class="card-title">By Payment Method</span></div>
      <div class="card-body" style="padding:14px">
        <?php if(empty($byMethod)): ?><div class="txt-c txt-m" style="padding:14px">No data</div><?php endif; ?>
        <?php foreach($byMethod as $m): ?>
        <div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--border)">
          <span class="fw7"><?=ucfirst($m['payment_method'])?></span>
          <div class="txt-r"><div class="fw7"><?=money($m['tot'])?></div><div class="txt-xs txt-m"><?=$m['cnt']?> txns</div></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><span class="card-title">By Category</span></div>
      <div class="card-body" style="padding:14px">
        <?php if(empty($topCats)): ?><div class="txt-c txt-m" style="padding:14px">No data</div><?php endif; ?>
        <?php foreach($topCats as $c): ?>
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
          <span class="fw7"><?=esc($c['cat'])?></span><span class="fw7"><?=money($c['rev'])?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-header"><span class="card-title">Daily Breakdown</span></div>
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Date</th><th>Transactions</th><th>Revenue</th><th>Avg per Txn</th></tr></thead>
      <tbody>
      <?php if(empty($daily)): ?>
        <tr><td colspan="4" class="txt-c txt-m" style="padding:20px">No sales in this period</td></tr>
      <?php else: foreach($daily as $d): ?>
      <tr>
        <td class="fw7"><?=date('l, F j Y',strtotime($d['sale_date']))?></td>
        <td><?=$d['txns']?></td>
        <td class="fw7"><?=money($d['rev'])?></td>
        <td class="txt-m"><?=$d['txns']>0?money($d['rev']/$d['txns']):'-'?></td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php if(!empty($chartLabels)): ?>
<script>
new Chart(document.getElementById('rptChart'),{type:'bar',data:{labels:<?=json_encode($chartLabels)?>,datasets:[{label:'Revenue',data:<?=json_encode($chartVals)?>,backgroundColor:'rgba(13,148,136,.7)',borderColor:'#0d9488',borderWidth:1,borderRadius:4}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{ticks:{callback:v=>'PHP '+v.toLocaleString()}},x:{grid:{display:false}}}}});
</script>
<?php endif; ?>
<?php pageEnd(); ?>
