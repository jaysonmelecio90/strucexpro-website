<?php
/* suppliers.php */
require_once '../includes/layout.php';
requireRole('admin','pharmacist');
$db=db();

if($_SERVER['REQUEST_METHOD']==='POST'){
  $a=$_POST['_a']??'';
  $d=['code'=>trim($_POST['code']??'')?:null,'name'=>trim($_POST['name']??''),'contact'=>trim($_POST['contact']??''),'phone'=>trim($_POST['phone']??''),'email'=>trim($_POST['email']??''),'address'=>trim($_POST['address']??''),'tin'=>trim($_POST['tin']??''),'terms'=>trim($_POST['terms']??''),'status'=>$_POST['status']??'active'];
  if($a==='save'){
    $id=intval($_POST['id']??0);
    if($id){$sets=implode(',',array_map(fn($k)=>"$k=:$k",array_keys($d)));$d['id']=$id;$db->prepare("UPDATE suppliers SET $sets WHERE id=:id")->execute($d);}
    else{$cols=implode(',',array_keys($d));$ph=':'.implode(',:',array_keys($d));$db->prepare("INSERT INTO suppliers ($cols) VALUES ($ph)")->execute($d);}
    flash('success','Supplier saved.');redirect('suppliers.php');
  }
  if($a==='delete'){$db->prepare("UPDATE suppliers SET status='inactive' WHERE id=?")->execute([intval($_POST['id'])]);flash('success','Supplier deactivated.');redirect('suppliers.php');}
}

$suppliers=$db->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();
pageHead('Suppliers'); sidebar('pages/suppliers.php'); flashBanner();
?>
<div class="page-hdr">
  <div><h1>Suppliers</h1><p><?=count($suppliers)?> suppliers</p></div>
  <button class="btn btn-primary" onclick="addSupp()"><i class="fa-solid fa-plus"></i> Add Supplier</button>
</div>
<div class="card">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Code</th><th>Name</th><th>Contact</th><th>Phone</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if(empty($suppliers)): ?>
        <tr><td colspan="7" class="txt-c txt-m" style="padding:30px">No suppliers yet</td></tr>
      <?php else: foreach($suppliers as $s): ?>
      <tr>
        <td class="txt-m"><?=esc($s['code']??'-')?></td>
        <td class="fw7"><?=esc($s['name'])?></td>
        <td><?=esc($s['contact']??'-')?></td>
        <td><?=esc($s['phone']??'-')?></td>
        <td class="txt-m"><?=esc($s['email']??'-')?></td>
        <td><span class="badge <?=$s['status']==='active'?'b-success':'b-muted'?>"><?=ucfirst($s['status'])?></span></td>
        <td>
          <div class="flex gap-1">
            <button class="btn btn-sm btn-outline" onclick='editSupp(<?=htmlspecialchars(json_encode($s),ENT_QUOTES)?>)'><i class="fa-solid fa-pen"></i></button>
            <form method="POST" style="display:inline" onsubmit="return confirm('Deactivate this supplier?')">
              <input type="hidden" name="_a" value="delete"><input type="hidden" name="id" value="<?=$s['id']?>">
              <button class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-bg" id="sModal">
  <div class="modal">
    <div class="modal-hdr"><h3 class="modal-title" id="sTitle"><i class="fa-solid fa-plus"></i> Add Supplier</h3>
      <button class="modal-close" onclick="closeModal('sModal')"><i class="fa-solid fa-xmark"></i></button></div>
    <form method="POST"><input type="hidden" name="_a" value="save"><input type="hidden" name="id" id="sId" value="0">
    <div class="modal-body">
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Name <span class="req">*</span></label><input type="text" name="name" id="sName" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Code</label><input type="text" name="code" id="sCode" class="form-control"></div>
        <div class="form-group"><label class="form-label">Contact Person</label><input type="text" name="contact" id="sContact" class="form-control"></div>
        <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" id="sPhone" class="form-control"></div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" id="sEmail" class="form-control"></div>
        <div class="form-group"><label class="form-label">TIN</label><input type="text" name="tin" id="sTin" class="form-control"></div>
        <div class="form-group"><label class="form-label">Payment Terms</label><input type="text" name="terms" id="sTerms" class="form-control" placeholder="e.g. Net 30"></div>
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" id="sStatus" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Address</label><textarea name="address" id="sAddr" class="form-control"></textarea></div>
    </div>
    <div class="modal-ftr"><button type="button" class="btn btn-outline" onclick="closeModal('sModal')">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
    </form>
  </div>
</div>

<script>
function addSupp(){
  document.getElementById('sTitle').innerHTML='<i class="fa-solid fa-plus"></i> Add Supplier';
  ['sId','sName','sCode','sContact','sPhone','sEmail','sTin','sTerms','sAddr'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('sId').value='0';
  document.getElementById('sStatus').value='active';
  openModal('sModal');
}
function editSupp(s){
  document.getElementById('sTitle').innerHTML='<i class="fa-solid fa-pen"></i> Edit Supplier';
  const f=(id,v)=>{const el=document.getElementById(id);if(el)el.value=v??''};
  f('sId',s.id);f('sName',s.name);f('sCode',s.code);f('sContact',s.contact);f('sPhone',s.phone);
  f('sEmail',s.email);f('sTin',s.tin);f('sTerms',s.terms);f('sAddr',s.address);f('sStatus',s.status);
  openModal('sModal');
}
</script>
<?php pageEnd(); ?>
