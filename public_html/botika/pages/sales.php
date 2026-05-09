<?php
/* sales.php */
require_once '../includes/layout.php';
$db=db();

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['_void'])){
  $id=intval($_POST['sale_id']); $reason=trim($_POST['void_reason']??'');
  $s=$db->prepare("SELECT * FROM sales WHERE id=? AND status='completed'");$s->execute([$id]);$sale=$s->fetch();
  if($sale){
    $items=$db->prepare("SELECT * FROM sale_items WHERE sale_id=?");$items->execute([$id]);
    foreach($items->fetchAll() as $item){
      $db->prepare("UPDATE products SET quantity=quantity+? WHERE id=?")->execute([$item['quantity'],$item['product_id']]);
      logInventory($item['product_id'],'sale',$item['quantity'],$sale['invoice_no'],'VOID: '.$reason);
    }
    $db->prepare("UPDATE sales SET status='void',void_reason=? WHERE id=?")->execute([$reason,$id]);
    logActivity('void_sale',"Invoice:{$sale['invoice_no']}");
    flash('success','Sale voided and stock restored.');
  } else flash('error','Cannot void this sale.');
  redirect('sales.php');
}

$start=$_GET['start']??date('Y-m-01'); $end=$_GET['end']??date('Y-m-d');
$method=$_GET['method']??''; $pg=max(1,intval($_GET['p']??1)); $lim=20;

// Build WHERE with bound params
$where=["s.sale_date BETWEEN :start AND :end"];
$params=['start'=>$start,'end'=>$end];
if($method!==''){ $where[]="s.payment_method=:method"; $params['method']=$method; }
$ws='WHERE '.implode(' AND ',$where);

$cs=$db->prepare("SELECT COUNT(*) FROM sales s $ws"); $cs->execute($params); $tot=(int)$cs->fetchColumn();
$pages=max(1,ceil($tot/$lim)); $off=($pg-1)*$lim;

$ss=$db->prepare("SELECT COALESCE(SUM(total),0) rev,COUNT(*) cnt FROM sales s $ws AND s.status='completed'");
$ss->execute($params); $summary=$ss->fetch();

$ls=$db->prepare("SELECT s.*,COALESCE(c.name,'Walk-in') cname,u.name uname FROM sales s LEFT JOIN customers c ON s.customer_id=c.id JOIN users u ON s.user_id=u.id $ws ORDER BY s.created_at DESC LIMIT $lim OFFSET $off");
$ls->execute($params); $sales=$ls->fetchAll();

pageHead('Sales History');sidebar('pages/sales.php');flashBanner();
?>
<div class="page-hdr">
  <div><h1>Sales History</h1><p><?=number_format($tot)?> transactions</p></div>
  <div class="flex gap-2">
    <span class="badge b-success" style="font-size:14px;padding:8px 14px"><?=money($summary['rev']??0)?> revenue</span>
    <span class="badge b-info" style="font-size:14px;padding:8px 14px"><?=$summary['cnt']??0?> completed</span>
  </div>
</div>
<div class="card" style="padding:14px;margin-bottom:16px">
  <form method="GET" class="filter-bar">
    <input type="date" name="start" class="form-control" value="<?=esc($start)?>" style="width:auto">
    <span class="txt-m">to</span>
    <input type="date" name="end" class="form-control" value="<?=esc($end)?>" style="width:auto">
    <select name="method" class="form-select" style="width:auto">
      <option value="">All Methods</option>
      <option value="cash" <?=$method==='cash'?'selected':''?>>Cash</option>
      <option value="gcash" <?=$method==='gcash'?'selected':''?>>GCash</option>
      <option value="maya" <?=$method==='maya'?'selected':''?>>Maya</option>
      <option value="card" <?=$method==='card'?'selected':''?>>Card</option>
      <option value="credit" <?=$method==='credit'?'selected':''?>>Credit</option>
    </select>
    <button class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
    <a href="sales.php" class="btn btn-outline">Reset</a>
  </form>
</div>
<div class="card">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Invoice</th><th>Customer</th><th>Date &amp; Time</th><th>Items</th><th>Total</th><th>Method</th><th>Cashier</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php if(empty($sales)): ?>
        <tr><td colspan="9" class="txt-c txt-m" style="padding:30px">No sales in this period</td></tr>
      <?php else: foreach($sales as $s): ?>
      <tr>
        <td class="fw7" style="color:var(--primary)"><?=esc($s['invoice_no'])?></td>
        <td><?=esc($s['cname'])?></td>
        <td class="txt-m txt-s nowrap"><?=date('M d, Y H:i',strtotime($s['created_at']))?></td>
        <td><?php $c=$db->prepare("SELECT COUNT(*) FROM sale_items WHERE sale_id=?");$c->execute([$s['id']]);echo $c->fetchColumn()?> items</td>
        <td class="fw7"><?=money($s['total'])?></td>
        <td><span class="badge b-info"><?=ucfirst($s['payment_method'])?></span></td>
        <td class="txt-m"><?=esc($s['uname'])?></td>
        <td><?php $bc=$s['status']==='completed'?'b-success':($s['status']==='void'?'b-danger':'b-warning'); ?><span class="badge <?=$bc?>"><?=ucfirst($s['status'])?></span></td>
        <td>
          <div class="flex gap-1">
            <?php if($s['status']==='completed'): ?>
            <button class="btn btn-sm btn-danger" onclick="voidSale(<?=$s['id']?>,<?=htmlspecialchars(json_encode($s['invoice_no']),ENT_QUOTES)?>)"><i class="fa-solid fa-ban"></i></button>
            <?php endif; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($pages>1): ?>
  <div style="padding:12px 20px;border-top:1px solid var(--border)">
    <div class="pagination">
      <?php for($i=max(1,$pg-2);$i<=min($pages,$pg+2);$i++): ?>
        <a href="?p=<?=$i?>&start=<?=urlencode($start)?>&end=<?=urlencode($end)?>&method=<?=urlencode($method)?>" class="pg-btn <?=$i==$pg?'on':''?>"><?=$i?></a>
      <?php endfor; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Void Modal -->
<div class="modal-bg" id="voidModal">
  <div class="modal">
    <div class="modal-hdr"><h3 class="modal-title"><i class="fa-solid fa-ban" style="color:var(--danger)"></i> Void Sale</h3>
      <button class="modal-close" onclick="closeModal('voidModal')"><i class="fa-solid fa-xmark"></i></button></div>
    <form method="POST">
      <input type="hidden" name="_void" value="1"><input type="hidden" name="sale_id" id="voidSaleId">
      <div class="modal-body">
        <p style="margin-bottom:14px">Voiding <strong id="voidInvNo"></strong> will restore stock levels.</p>
        <div class="form-group"><label class="form-label">Void Reason <span class="req">*</span></label>
          <textarea name="void_reason" class="form-control" required placeholder="Enter reason..."></textarea></div>
      </div>
      <div class="modal-ftr">
        <button type="button" class="btn btn-outline" onclick="closeModal('voidModal')">Cancel</button>
        <button type="submit" class="btn btn-danger"><i class="fa-solid fa-ban"></i> Void Sale</button>
      </div>
    </form>
  </div>
</div>

<script>
function voidSale(id,inv){
  document.getElementById('voidSaleId').value=id;
  document.getElementById('voidInvNo').textContent=inv;
  openModal('voidModal');
}
</script>
<?php pageEnd(); ?>
