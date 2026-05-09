<?php
/* inventory.php */
require_once '../includes/layout.php';
requireRole('admin','pharmacist');
$db=db();

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['_adjust'])){
  $pid=intval($_POST['product_id']);
  $type=$_POST['type']??'add';
  $qty=intval($_POST['quantity']);
  $note=trim($_POST['note']??'');
  if($pid && $qty>0){
    $change = in_array($type,['add','returned']) ? $qty : -$qty;
    $db->prepare("UPDATE products SET quantity=quantity+? WHERE id=?")->execute([$change,$pid]);
    logInventory($pid,$type,$change,'',$note);
    flash('success','Stock adjusted.');
  } else flash('error','Invalid input.');
  redirect('inventory.php');
}

$products=$db->query("SELECT p.*,c.name cat FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.status='active' ORDER BY p.quantity ASC, p.name")->fetchAll();
$logs=$db->query("SELECT il.*,p.name pname,u.name uname FROM inventory_logs il JOIN products p ON il.product_id=p.id JOIN users u ON il.user_id=u.id ORDER BY il.created_at DESC LIMIT 50")->fetchAll();

pageHead('Inventory'); sidebar('pages/inventory.php'); flashBanner();
?>
<div class="page-hdr">
  <div><h1>Inventory</h1><p>Stock levels and adjustments</p></div>
</div>

<div class="tabs" data-tabs>
  <button class="tab-btn on" data-tab="i-stock">Stock Levels</button>
  <button class="tab-btn" data-tab="i-logs">Recent Adjustments</button>
</div>

<div id="i-stock" class="tab-pane on">
  <div class="card">
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>Product</th><th>Category</th><th>Stock</th><th>Min</th><th>Status</th><th>Adjust</th></tr></thead>
        <tbody>
        <?php foreach($products as $p):
          $pct=min(100,$p['quantity']*100/max(1,$p['min_quantity'])*0.5);
          $status = $p['quantity']<=0 ? ['Out of stock','b-danger'] : ($p['quantity']<=$p['min_quantity'] ? ['Low','b-warning'] : ['OK','b-success']);
        ?>
        <tr>
          <td class="fw7"><?=esc($p['name'])?><?php if($p['strength']): ?> <span class="txt-m txt-xs"><?=esc($p['strength'])?></span><?php endif; ?></td>
          <td class="txt-m"><?=esc($p['cat']??'-')?></td>
          <td>
            <span style="font-size:16px;font-weight:800"><?=$p['quantity']?></span> <span class="txt-m"><?=esc($p['unit'])?></span>
            <div class="stock-bar" style="max-width:120px"><div class="stock-fill" style="width:<?=$pct?>%;background:<?=$pct<30?'var(--danger)':($pct<60?'var(--warning)':'var(--success)')?>"></div></div>
          </td>
          <td class="txt-m"><?=$p['min_quantity']?></td>
          <td><span class="badge <?=$status[1]?>"><?=$status[0]?></span></td>
          <td>
            <button class="btn btn-sm btn-outline" onclick="adjustStock(<?=$p['id']?>,<?=htmlspecialchars(json_encode($p['name']),ENT_QUOTES)?>)"><i class="fa-solid fa-sliders"></i> Adjust</button>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div id="i-logs" class="tab-pane">
  <div class="card">
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>Date</th><th>Product</th><th>Type</th><th>Change</th><th>Before</th><th>After</th><th>By</th><th>Note</th></tr></thead>
        <tbody>
        <?php if(empty($logs)): ?>
          <tr><td colspan="8" class="txt-c txt-m" style="padding:30px">No adjustments yet</td></tr>
        <?php else: foreach($logs as $l): ?>
        <tr>
          <td class="txt-m txt-s nowrap"><?=date('M d H:i',strtotime($l['created_at']))?></td>
          <td class="fw7"><?=esc($l['pname'])?></td>
          <td><span class="badge b-muted"><?=ucfirst($l['type'])?></span></td>
          <td class="fw7" style="color:<?=$l['qty_change']>=0?'var(--success)':'var(--danger)'?>"><?=$l['qty_change']>=0?'+':''?><?=$l['qty_change']?></td>
          <td class="txt-m"><?=$l['qty_before']?></td>
          <td class="fw7"><?=$l['qty_after']?></td>
          <td class="txt-m"><?=esc($l['uname'])?></td>
          <td class="txt-m txt-s"><?=esc($l['note']??'-')?></td>
        </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal-bg" id="adjModal">
  <div class="modal">
    <div class="modal-hdr"><h3 class="modal-title"><i class="fa-solid fa-sliders"></i> Adjust Stock</h3>
      <button class="modal-close" onclick="closeModal('adjModal')"><i class="fa-solid fa-xmark"></i></button></div>
    <form method="POST"><input type="hidden" name="_adjust" value="1"><input type="hidden" name="product_id" id="adjPid">
    <div class="modal-body">
      <p class="mb-3" style="font-weight:700" id="adjPName"></p>
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Type</label>
          <select name="type" class="form-select" required>
            <option value="add">Add (Stock In)</option>
            <option value="deduct">Deduct (Stock Out)</option>
            <option value="correction">Correction</option>
            <option value="expired">Expired</option>
            <option value="damaged">Damaged</option>
            <option value="returned">Returned</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Quantity <span class="req">*</span></label><input type="number" name="quantity" class="form-control" min="1" value="1" required></div>
      </div>
      <div class="form-group"><label class="form-label">Note</label><textarea name="note" class="form-control" placeholder="Reason..."></textarea></div>
    </div>
    <div class="modal-ftr"><button type="button" class="btn btn-outline" onclick="closeModal('adjModal')">Cancel</button><button type="submit" class="btn btn-primary">Apply</button></div>
    </form>
  </div>
</div>

<script>
function adjustStock(id,name){
  document.getElementById('adjPid').value=id;
  document.getElementById('adjPName').textContent=name;
  openModal('adjModal');
}
</script>
<?php pageEnd(); ?>
