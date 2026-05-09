<?php
/* users.php */
require_once '../includes/layout.php';
requireRole('admin');
$db=db();

if($_SERVER['REQUEST_METHOD']==='POST'){
  $a=$_POST['_a']??'';
  if($a==='save'){
    $id=intval($_POST['id']??0);
    $d=['name'=>trim($_POST['name']??''),'username'=>trim($_POST['username']??''),'role'=>$_POST['role']??'cashier','email'=>trim($_POST['email']??''),'phone'=>trim($_POST['phone']??''),'status'=>$_POST['status']??'active'];
    if($id){
      $sets=implode(',',array_map(fn($k)=>"$k=:$k",array_keys($d)));
      if(!empty($_POST['password'])){
        $d['password']=password_hash($_POST['password'],PASSWORD_DEFAULT);
        $sets.=',password=:password,password_changed_at=NOW()';
      }
      $d['id']=$id;
      $db->prepare("UPDATE users SET $sets WHERE id=:id")->execute($d);
    } else {
      if(empty($_POST['password'])){flash('error','Password required.');redirect('users.php');}
      $d['password']=password_hash($_POST['password'],PASSWORD_DEFAULT);
      $db->prepare("INSERT INTO users (name,username,password,password_changed_at,role,email,phone,status) VALUES (:name,:username,:password,NOW(),:role,:email,:phone,:status)")->execute($d);
    }
    flash('success','User saved.'); redirect('users.php');
  }
  if($a==='toggle'){
    $u=$db->prepare("SELECT status FROM users WHERE id=?");$u->execute([intval($_POST['id'])]);$cur=$u->fetchColumn();
    $new=$cur==='active'?'inactive':'active';
    $db->prepare("UPDATE users SET status=? WHERE id=?")->execute([$new,intval($_POST['id'])]);
    flash('success',"User $new."); redirect('users.php');
  }
}

$users=$db->query("SELECT * FROM users ORDER BY role,name")->fetchAll();
pageHead('Users'); sidebar('pages/users.php'); flashBanner();
?>
<div class="page-hdr">
  <div><h1>User Management</h1><p><?=count($users)?> users</p></div>
  <button class="btn btn-primary" onclick="addUser()"><i class="fa-solid fa-user-plus"></i> Add User</button>
</div>
<div class="card">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>#</th><th>Name</th><th>Username</th><th>Role</th><th>Email</th><th>Last Login</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($users as $i=>$u): ?>
      <tr>
        <td class="txt-m"><?=$i+1?></td>
        <td class="fw7"><?=esc($u['name'])?></td>
        <td><code style="background:var(--surface2);padding:2px 8px;border-radius:5px;font-size:12px"><?=esc($u['username'])?></code></td>
        <td><?php $rb=['admin'=>'b-danger','pharmacist'=>'b-primary','cashier'=>'b-muted'][$u['role']]??'b-muted';?><span class="badge <?=$rb?>"><?=ucfirst($u['role'])?></span></td>
        <td class="txt-m"><?=esc($u['email']??'-')?></td>
        <td class="txt-m txt-s"><?=$u['last_login']?date('M d Y H:i',strtotime($u['last_login'])):'Never'?></td>
        <td>
          <form method="POST" style="display:inline"><input type="hidden" name="_a" value="toggle"><input type="hidden" name="id" value="<?=$u['id']?>">
            <button class="badge <?=$u['status']==='active'?'b-success':'b-danger'?>" style="border:none;cursor:pointer;font-size:12px"><?=ucfirst($u['status'])?></button>
          </form>
        </td>
        <td>
          <button class="btn btn-sm btn-outline" onclick='editUser(<?=htmlspecialchars(json_encode($u),ENT_QUOTES)?>)'><i class="fa-solid fa-pen"></i></button>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-bg" id="uModal">
  <div class="modal"><div class="modal-hdr"><h3 class="modal-title" id="uTitle"><i class="fa-solid fa-user-plus"></i> Add User</h3>
    <button class="modal-close" onclick="closeModal('uModal')"><i class="fa-solid fa-xmark"></i></button></div>
  <form method="POST"><input type="hidden" name="_a" value="save"><input type="hidden" name="id" id="uId" value="0">
  <div class="modal-body">
    <div class="grid-2">
      <div class="form-group"><label class="form-label">Full Name <span class="req">*</span></label><input type="text" name="name" id="uName" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Username <span class="req">*</span></label><input type="text" name="username" id="uUser" class="form-control" required></div>
      <div class="form-group">
        <label class="form-label">Password <span id="pwStar" class="req">*</span></label>
        <input type="password" name="password" id="uPw" class="form-control">
        <div class="form-hint" id="pwHint"></div>
      </div>
      <div class="form-group"><label class="form-label">Role</label>
        <select name="role" id="uRole" class="form-select">
          <option value="cashier">Cashier</option>
          <option value="pharmacist">Pharmacist</option>
          <option value="admin">Admin</option>
        </select></div>
      <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" id="uEmail" class="form-control"></div>
      <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" id="uPhone" class="form-control"></div>
    </div>
    <div class="form-group"><label class="form-label">Status</label>
      <select name="status" id="uStatus" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
  </div>
  <div class="modal-ftr"><button type="button" class="btn btn-outline" onclick="closeModal('uModal')">Cancel</button><button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save User</button></div>
  </form></div>
</div>
<script>
function addUser(){
  document.getElementById('uTitle').innerHTML='<i class="fa-solid fa-user-plus"></i> Add User';
  ['uId','uName','uUser','uEmail','uPhone','uPw'].forEach(id=>{const el=document.getElementById(id);if(el)el.value=''});
  document.getElementById('uId').value='0';
  document.getElementById('uRole').value='cashier';
  document.getElementById('uStatus').value='active';
  document.getElementById('uPw').required=true;
  document.getElementById('pwStar').textContent='*';
  document.getElementById('pwHint').textContent='';
  openModal('uModal');
}
function editUser(u){
  document.getElementById('uTitle').innerHTML='<i class="fa-solid fa-pen"></i> Edit User';
  const f=(id,v)=>{const el=document.getElementById(id);if(el)el.value=v??''};
  f('uId',u.id);f('uName',u.name);f('uUser',u.username);f('uRole',u.role);
  f('uEmail',u.email);f('uPhone',u.phone);f('uStatus',u.status);
  document.getElementById('uPw').value='';
  document.getElementById('uPw').required=false;
  document.getElementById('pwStar').textContent='';
  document.getElementById('pwHint').textContent='Leave blank to keep current password.';
  openModal('uModal');
}
</script>
<?php pageEnd(); ?>
