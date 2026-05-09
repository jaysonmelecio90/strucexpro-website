<?php
/* purchases.php */
require_once '../includes/layout.php';
requireRole('admin','pharmacist');
$db=db();

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['_receive'])){
  $id=intval($_POST['po_id']);
  try{
    $db->beginTransaction();
    $db->prepare("UPDATE purchases SET status='received', received_date=CURDATE() WHERE id=?")->execute([$id]);
    $items=$db->prepare("SELECT * FROM purchase_items WHERE purchase_id=?");$items->execute([$id]);
    foreach($items->fetchAll() as $it){
      if($it['product_id']){
        $db->prepare("UPDATE products SET quantity=quantity+? WHERE id=?")->execute([$it['quantity'],$it['product_id']]);
        logInventory($it['product_id'],'purchase',$it['quantity'],"PO#$id");
      }
    }
    $db->commit();
    flash('success','Purchase order received and stock updated.');
  }catch(\Exception $e){$db->rollBack();flash('error',$e->getMessage());}
  redirect('purchases.php');
}

$pos=$db->query("SELECT p.*,s.name sname,u.name uname FROM purchases p LEFT JOIN suppliers s ON p.supplier_id=s.id JOIN users u ON p.user_id=u.id ORDER BY p.created_at DESC")->fetchAll();

pageHead('Purchases'); sidebar('pages/purchases.php'); flashBanner();
?>
<div class="page-hdr">
  <div><h1>Purchase Orders</h1><p><?=count($pos)?> orders</p></div>
</div>

<?php if(empty($pos)): ?>
<div class="card card-body txt-c" style="padding:50px">
  <i class="fa-solid fa-cart-flatbed" style="font-size:42px;color:var(--txt-l);margin-bottom:14px"></i>
  <h3 class="mb-2">No purchase orders yet</h3>
  <p class="txt-m">Create POs to track stock coming in from suppliers.</p>
</div>
<?php else: ?>
<div class="card">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>PO #</th><th>Supplier</th><th>Order Date</th><th>Expected</th><th>Total</th><th>Status</th><th>By</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($pos as $p): ?>
      <tr>
        <td class="fw7" style="color:var(--primary)"><?=esc($p['po_number'])?></td>
        <td><?=esc($p['sname']??'-')?></td>
        <td class="txt-m"><?=$p['order_date']?date('M d, Y',strtotime($p['order_date'])):'-'?></td>
        <td class="txt-m"><?=$p['expected_date']?date('M d, Y',strtotime($p['expected_date'])):'-'?></td>
        <td class="fw7"><?=money($p['total'])?></td>
        <td><?php $bc=['draft'=>'b-muted','ordered'=>'b-info','partial'=>'b-warning','received'=>'b-success','cancelled'=>'b-danger'][$p['status']]??'b-muted';?><span class="badge <?=$bc?>"><?=ucfirst($p['status'])?></span></td>
        <td class="txt-m"><?=esc($p['uname'])?></td>
        <td>
          <?php if(in_array($p['status'],['draft','ordered','partial'])): ?>
          <form method="POST" style="display:inline" onsubmit="return confirm('Mark as received? Stock will be added.')">
            <input type="hidden" name="_receive" value="1"><input type="hidden" name="po_id" value="<?=$p['id']?>">
            <button class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i> Receive</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
<?php pageEnd(); ?>
