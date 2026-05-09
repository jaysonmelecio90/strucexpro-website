<?php
/* customers.php */
require_once '../includes/layout.php';
$db=db();

if($_SERVER['REQUEST_METHOD']==='POST'){
  $a=$_POST['_a']??'';
  $d=['name'=>trim($_POST['name']??''),'phone'=>trim($_POST['phone']??''),'email'=>trim($_POST['email']??''),'address'=>trim($_POST['address']??''),'dob'=>$_POST['dob']?:null,'gender'=>$_POST['gender']?:null,'notes'=>trim($_POST['notes']??'')];
  if($a==='save'){
    $id=intval($_POST['id']??0);
    if($id){$sets=implode(',',array_map(fn($k)=>"$k=:$k",array_keys($d)));$d['id']=$id;$db->prepare("UPDATE customers SET $sets WHERE id=:id")->execute($d);}
    else{$db->prepare("INSERT INTO customers (name,phone,email,address,dob,gender,notes) VALUES (:name,:phone,:email,:address,:dob,:gender,:notes)")->execute($d);}
    flash('success','Customer saved.');redirect('customers.php');
  }
  if($a==='delete'){$db->prepare("DELETE FROM customers WHERE id=?")->execute([intval($_POST['id'])]);flash('success','Deleted.');redirect('customers.php');}
}

$q=trim($_GET['q']??'');
if($q){
  $stmt=$db->prepare("SELECT * FROM customers WHERE name LIKE ? OR phone LIKE ? OR email LIKE ? ORDER BY name");
  $stmt->execute(["%$q%","%$q%","%$q%"]);
} else {
  $stmt=$db->query("SELECT * FROM customers ORDER BY name");
}
$custs=$stmt->fetchAll();
pageHead('Customers');sidebar('pages/customers.php');flashBanner();
?>
<div class="page-hdr">
  <div><h1>Customers</h1><p><?=count($custs)?> registered</p></div>
  <button class="btn btn-primary" onclick="openModal('custModal')"><i class="fa-solid fa-user-plus"></i> Add Customer</button>
</div>
<div class="card" style="padding:14px;margin-bottom:16px">
  <form method="GET" class="filter-bar">
    <div class="input-icon" style="flex:1"><i class="ico fa-solid fa-magnifying-glass"></i>
      <input type="text" name="q" class="form-control" placeholder="Name, phone, email..." value="<?=esc($q)?>"></div>
    <button class="btn btn-primary">Search</button><a href="customers.php" class="btn btn-outline">Clear</a>
  </form>
</div>
<div class="card">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Email</th><th>DOB</th><th>Registered</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if(empty($custs)): ?>
        <tr><td colspan="7" class="txt-c txt-m" style="padding:30px">No customers yet</td></tr>
      <?php else: foreach($custs as $i=>$c): ?>
      <tr>
        <td class="txt-m"><?=$i+1?></td>
        <td class="fw7"><?=esc($c['name'])?></td>
        <td><?=esc($c['phone']??'-')?></td>
        <td class="txt-m"><?=esc($c['email']??'-')?></td>
        <td class="txt-m"><?=$c['dob']?date('M d, Y',strtotime($c['dob'])):'-'?></td>
        <td class="txt-m txt-s"><?=date('M d, Y',strtotime($c['created_at']))?></td>
        <td>
          <div class="flex gap-1">
            <button class="btn btn-sm btn-outline" onclick='editCust(<?=htmlspecialchars(json_encode($c),ENT_QUOTES)?>)'><i class="fa-solid fa-pen"></i></button>
            <form method="POST" style="display:inline" onsubmit="return confirm('Delete this customer?')">
              <input type="hidden" name="_a" value="delete"><input type="hidden" name="id" value="<?=$c['id']?>">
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
<div class="modal-bg" id="custModal">
  <div class="modal">
    <div class="modal-hdr"><h3 class="modal-title" id="custTitle"><i class="fa-solid fa-user-plus"></i> Add Customer</h3>
      <button class="modal-close" onclick="closeModal('custModal')"><i class="fa-solid fa-xmark"></i></button></div>
    <form method="POST"><input type="hidden" name="_a" value="save"><input type="hidden" name="id" id="cId" value="0">
    <div class="modal-body">
      <div class="form-group"><label class="form-label">Full Name <span class="req">*</span></label><input type="text" name="name" id="cName" class="form-control" required></div>
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" id="cPhone" class="form-control"></div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" id="cEmail" class="form-control"></div>
        <div class="form-group"><label class="form-label">Date of Birth</label><input type="date" name="dob" id="cDob" class="form-control"></div>
        <div class="form-group"><label class="form-label">Gender</label>
          <select name="gender" id="cGender" class="form-select"><option value="">&mdash; Select &mdash;</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Address</label><textarea name="address" id="cAddr" class="form-control"></textarea></div>
      <div class="form-group"><label class="form-label">Notes / Allergies</label><textarea name="notes" id="cNotes" class="form-control"></textarea></div>
    </div>
    <div class="modal-ftr"><button type="button" class="btn btn-outline" onclick="closeModal('custModal')">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
    </form>
  </div>
</div>
<script>
function editCust(c){
  document.getElementById('custTitle').innerHTML='<i class="fa-solid fa-pen"></i> Edit Customer';
  const f=(id,v)=>{const el=document.getElementById(id);if(el)el.value=v??''};
  f('cId',c.id);f('cName',c.name);f('cPhone',c.phone);f('cEmail',c.email);f('cDob',c.dob);f('cGender',c.gender);f('cAddr',c.address);f('cNotes',c.notes);
  openModal('custModal');
}
</script>
<?php pageEnd(); ?>
