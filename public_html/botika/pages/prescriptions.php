<?php
/* prescriptions.php */
require_once '../includes/layout.php';
$db=db();

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['_save'])){
  $rxNo = trim($_POST['rx_number']??'') ?: nextRX();
  $d=[
    'rx_number'=>$rxNo,
    'customer_id'=>intval($_POST['customer_id']??0)?:null,
    'doctor_name'=>trim($_POST['doctor_name']??''),
    'doctor_prc'=>trim($_POST['doctor_prc']??''),
    'doctor_clinic'=>trim($_POST['doctor_clinic']??''),
    'prescription_date'=>$_POST['prescription_date']?:null,
    'valid_until'=>$_POST['valid_until']?:null,
    'diagnosis'=>trim($_POST['diagnosis']??''),
    'notes'=>trim($_POST['notes']??''),
    'status'=>$_POST['status']??'pending',
  ];
  $cols=implode(',',array_keys($d));$ph=':'.implode(',:',array_keys($d));
  $db->prepare("INSERT INTO prescriptions ($cols) VALUES ($ph)")->execute($d);
  flash('success',"Prescription $rxNo created.");
  redirect('prescriptions.php');
}

$rxs=$db->query("SELECT r.*,c.name cname FROM prescriptions r LEFT JOIN customers c ON r.customer_id=c.id ORDER BY r.created_at DESC LIMIT 100")->fetchAll();
$customers=$db->query("SELECT id,name,phone FROM customers ORDER BY name")->fetchAll();

pageHead('Prescriptions'); sidebar('pages/prescriptions.php'); flashBanner();
?>
<div class="page-hdr">
  <div><h1>Prescriptions</h1><p><?=count($rxs)?> records</p></div>
  <button class="btn btn-primary" onclick="openModal('rxModal')"><i class="fa-solid fa-plus"></i> New Rx</button>
</div>
<div class="card">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Rx #</th><th>Customer</th><th>Doctor</th><th>Date</th><th>Valid Until</th><th>Status</th><th>Created</th></tr></thead>
      <tbody>
      <?php if(empty($rxs)): ?>
        <tr><td colspan="7" class="txt-c txt-m" style="padding:30px">No prescriptions yet</td></tr>
      <?php else: foreach($rxs as $r): ?>
      <tr>
        <td class="fw7" style="color:var(--primary)"><?=esc($r['rx_number'])?></td>
        <td><?=esc($r['cname']??'-')?></td>
        <td><?=esc($r['doctor_name']??'-')?><?php if($r['doctor_prc']): ?><br><span class="txt-m txt-xs">PRC: <?=esc($r['doctor_prc'])?></span><?php endif; ?></td>
        <td class="txt-m"><?=$r['prescription_date']?date('M d, Y',strtotime($r['prescription_date'])):'-'?></td>
        <td class="txt-m"><?=$r['valid_until']?date('M d, Y',strtotime($r['valid_until'])):'-'?></td>
        <td><?php $bc=['pending'=>'b-warning','dispensed'=>'b-success','partial'=>'b-info','expired'=>'b-danger','cancelled'=>'b-muted'][$r['status']]??'b-muted';?><span class="badge <?=$bc?>"><?=ucfirst($r['status'])?></span></td>
        <td class="txt-m txt-s"><?=date('M d H:i',strtotime($r['created_at']))?></td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-bg" id="rxModal">
  <div class="modal modal-lg">
    <div class="modal-hdr"><h3 class="modal-title"><i class="fa-solid fa-file-prescription"></i> New Prescription</h3>
      <button class="modal-close" onclick="closeModal('rxModal')"><i class="fa-solid fa-xmark"></i></button></div>
    <form method="POST"><input type="hidden" name="_save" value="1">
    <div class="modal-body">
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Rx Number</label><input type="text" name="rx_number" class="form-control" placeholder="Auto-generated if blank"></div>
        <div class="form-group"><label class="form-label">Customer</label>
          <select name="customer_id" class="form-select"><option value="">Walk-in / Anonymous</option>
            <?php foreach($customers as $c): ?><option value="<?=$c['id']?>"><?=esc($c['name'])?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Doctor Name</label><input type="text" name="doctor_name" class="form-control"></div>
        <div class="form-group"><label class="form-label">Doctor PRC #</label><input type="text" name="doctor_prc" class="form-control"></div>
        <div class="form-group"><label class="form-label">Clinic / Hospital</label><input type="text" name="doctor_clinic" class="form-control"></div>
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" class="form-select"><option value="pending">Pending</option><option value="partial">Partially Dispensed</option><option value="dispensed">Dispensed</option><option value="expired">Expired</option><option value="cancelled">Cancelled</option></select>
        </div>
        <div class="form-group"><label class="form-label">Prescription Date</label><input type="date" name="prescription_date" class="form-control" value="<?=date('Y-m-d')?>"></div>
        <div class="form-group"><label class="form-label">Valid Until</label><input type="date" name="valid_until" class="form-control"></div>
      </div>
      <div class="form-group"><label class="form-label">Diagnosis</label><textarea name="diagnosis" class="form-control"></textarea></div>
      <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control"></textarea></div>
    </div>
    <div class="modal-ftr"><button type="button" class="btn btn-outline" onclick="closeModal('rxModal')">Cancel</button><button type="submit" class="btn btn-primary">Create Rx</button></div>
    </form>
  </div>
</div>
<?php pageEnd(); ?>
