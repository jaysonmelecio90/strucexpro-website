<?php
/* products.php */
require_once '../includes/layout.php';
requireRole('admin','pharmacist');
$db=db();

const UPLOAD_DIR = __DIR__.'/../assets/uploads/products/';
const UPLOAD_URL_REL = 'assets/uploads/products/';
const ALLOWED_IMG = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
const MAX_IMG_BYTES = 2 * 1024 * 1024;

function handleProductImage(?array $file, ?string $existing): array {
  // returns [imagePathOrNull, errorOrNull]
  if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    return [$existing, null];
  }
  if ($file['error'] !== UPLOAD_ERR_OK)         return [$existing, 'Upload failed (error '.$file['error'].').'];
  if ($file['size'] > MAX_IMG_BYTES)            return [$existing, 'Image must be 2 MB or smaller.'];
  $mime = mime_content_type($file['tmp_name']) ?: '';
  if (!isset(ALLOWED_IMG[$mime]))               return [$existing, 'Only JPG, PNG, WEBP, or GIF allowed.'];
  $ext = ALLOWED_IMG[$mime];
  if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0775, true);
  $name = bin2hex(random_bytes(8)).'.'.$ext;
  $dest = UPLOAD_DIR.$name;
  if (!move_uploaded_file($file['tmp_name'], $dest)) return [$existing, 'Could not save uploaded file.'];
  // Delete old image if any
  if ($existing && str_starts_with($existing, UPLOAD_URL_REL)) {
    $old = __DIR__.'/../'.$existing;
    if (is_file($old)) @unlink($old);
  }
  return [UPLOAD_URL_REL.$name, null];
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  $a=$_POST['_a']??'';
  if($a==='save'){
    $id=intval($_POST['id']??0);
    // Determine existing image (if editing)
    $existingImg = null;
    if ($id) {
      $g = $db->prepare("SELECT image FROM products WHERE id=?");
      $g->execute([$id]); $existingImg = $g->fetchColumn() ?: null;
    }
    // Optional image removal
    if (!empty($_POST['remove_image']) && $existingImg) {
      if (str_starts_with($existingImg, UPLOAD_URL_REL)) {
        $old = __DIR__.'/../'.$existingImg;
        if (is_file($old)) @unlink($old);
      }
      $existingImg = null;
    }
    // Handle upload
    [$imgPath, $imgErr] = handleProductImage($_FILES['image'] ?? null, $existingImg);
    if ($imgErr) { flash('error', $imgErr); redirect('products.php'); }

    $d=[
      'sku'=>trim($_POST['sku']??''),
      'barcode'=>trim($_POST['barcode']??'') ?: null,
      'category_id'=>intval($_POST['category_id']??0) ?: null,
      'supplier_id'=>intval($_POST['supplier_id']??0) ?: null,
      'name'=>trim($_POST['name']??''),
      'generic_name'=>trim($_POST['generic_name']??''),
      'brand'=>trim($_POST['brand']??''),
      'dosage_form'=>$_POST['dosage_form']??'tablet',
      'strength'=>trim($_POST['strength']??''),
      'unit'=>trim($_POST['unit']??'pc'),
      'selling_price'=>(float)($_POST['selling_price']??0),
      'cost_price'=>(float)($_POST['cost_price']??0),
      'quantity'=>(int)($_POST['quantity']??0),
      'min_quantity'=>(int)($_POST['min_quantity']??10),
      'requires_rx'=>!empty($_POST['requires_rx'])?1:0,
      'is_controlled'=>!empty($_POST['is_controlled'])?1:0,
      'status'=>$_POST['status']??'active',
      'image'=>$imgPath,
    ];
    if($id){
      $sets=implode(',',array_map(fn($k)=>"$k=:$k",array_keys($d)));
      $d['id']=$id;
      $db->prepare("UPDATE products SET $sets WHERE id=:id")->execute($d);
    } else {
      $cols=implode(',',array_keys($d)); $ph=':'.implode(',:',array_keys($d));
      $db->prepare("INSERT INTO products ($cols) VALUES ($ph)")->execute($d);
    }
    flash('success','Product saved.'); redirect('products.php');
  }
  if($a==='delete'){
    $db->prepare("UPDATE products SET status='discontinued' WHERE id=?")->execute([intval($_POST['id'])]);
    flash('success','Product discontinued.'); redirect('products.php');
  }
}

$q=trim($_GET['q']??'');
if($q){
  $stmt=$db->prepare("SELECT p.*,c.name cat FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.name LIKE ? OR p.sku LIKE ? OR p.generic_name LIKE ? ORDER BY p.name");
  $stmt->execute(["%$q%","%$q%","%$q%"]);
} else {
  $stmt=$db->query("SELECT p.*,c.name cat FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.name");
}
$products=$stmt->fetchAll();
$categories=$db->query("SELECT * FROM categories WHERE status='active' ORDER BY name")->fetchAll();
$suppliers=$db->query("SELECT * FROM suppliers WHERE status='active' ORDER BY name")->fetchAll();

pageHead('Products'); sidebar('pages/products.php'); flashBanner();
?>
<div class="page-hdr">
  <div><h1>Products</h1><p><?=count($products)?> items in catalog</p></div>
  <button class="btn btn-primary" onclick="addProd()"><i class="fa-solid fa-plus"></i> Add Product</button>
</div>
<div class="card" style="padding:14px;margin-bottom:16px">
  <form method="GET" class="filter-bar">
    <div class="input-icon" style="flex:1"><i class="ico fa-solid fa-magnifying-glass"></i>
      <input type="text" name="q" class="form-control" placeholder="Search by name, SKU, generic..." value="<?=esc($q)?>"></div>
    <button class="btn btn-primary">Search</button><a href="products.php" class="btn btn-outline">Clear</a>
  </form>
</div>
<div class="card">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Image</th><th>SKU</th><th>Name</th><th>Category</th><th>Strength</th><th>Stock</th><th>Cost</th><th>Price</th><th>Flags</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if(empty($products)): ?>
        <tr><td colspan="11" class="txt-c txt-m" style="padding:30px">No products yet</td></tr>
      <?php else: foreach($products as $p): ?>
      <tr>
        <td>
          <?php if($p['image']): ?>
            <img src="<?=BASE_URL.esc($p['image'])?>" alt="" style="width:42px;height:42px;border-radius:7px;object-fit:cover;border:1px solid var(--border)">
          <?php else: ?>
            <div style="width:42px;height:42px;border-radius:7px;background:var(--primary-xl);color:var(--primary);display:grid;place-items:center;border:1px solid var(--border)"><i class="fa-solid fa-pills"></i></div>
          <?php endif; ?>
        </td>
        <td class="txt-m txt-s"><?=esc($p['sku']??'-')?></td>
        <td class="fw7"><?=esc($p['name'])?><?php if($p['generic_name']): ?><br><span class="txt-m txt-xs"><?=esc($p['generic_name'])?></span><?php endif; ?></td>
        <td><span class="badge b-muted"><?=esc($p['cat']??'-')?></span></td>
        <td class="txt-m"><?=esc($p['strength']??'-')?></td>
        <td class="fw7" style="color:<?=$p['quantity']<=$p['min_quantity']?'var(--danger)':'var(--txt)'?>"><?=$p['quantity']?> <span class="txt-m txt-xs"><?=esc($p['unit'])?></span></td>
        <td class="txt-m"><?=money($p['cost_price'])?></td>
        <td class="fw7"><?=money($p['selling_price'])?></td>
        <td>
          <?php if($p['requires_rx']): ?><span class="badge b-warning">Rx</span><?php endif; ?>
          <?php if($p['is_controlled']): ?><span class="badge b-danger">S2</span><?php endif; ?>
        </td>
        <td><span class="badge <?=$p['status']==='active'?'b-success':'b-muted'?>"><?=ucfirst($p['status'])?></span></td>
        <td>
          <div class="flex gap-1">
            <button class="btn btn-sm btn-outline" onclick='editProd(<?=htmlspecialchars(json_encode($p),ENT_QUOTES)?>)'><i class="fa-solid fa-pen"></i></button>
            <form method="POST" style="display:inline" onsubmit="return confirm('Discontinue this product?')">
              <input type="hidden" name="_a" value="delete"><input type="hidden" name="id" value="<?=$p['id']?>">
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

<div class="modal-bg" id="pModal">
  <div class="modal modal-lg">
    <div class="modal-hdr"><h3 class="modal-title" id="pTitle"><i class="fa-solid fa-plus"></i> Add Product</h3>
      <button class="modal-close" onclick="closeModal('pModal')"><i class="fa-solid fa-xmark"></i></button></div>
    <form method="POST" enctype="multipart/form-data"><input type="hidden" name="_a" value="save"><input type="hidden" name="id" id="pId" value="0">
    <div class="modal-body">
      <div class="form-group" style="display:flex;gap:14px;align-items:flex-start">
        <div id="pImgPreviewBox" style="flex-shrink:0">
          <img id="pImgPreview" src="" alt="" style="display:none;width:90px;height:90px;border-radius:10px;object-fit:cover;border:1.5px solid var(--border)">
          <div id="pImgPlaceholder" style="width:90px;height:90px;border-radius:10px;background:var(--primary-xl);color:var(--primary);display:grid;place-items:center;font-size:32px;border:1.5px dashed var(--border-d)"><i class="fa-solid fa-image"></i></div>
        </div>
        <div style="flex:1">
          <label class="form-label">Product Image</label>
          <input type="file" name="image" id="pImgFile" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control" onchange="previewProdImg(this)">
          <div class="form-hint">JPG, PNG, WEBP, or GIF &mdash; max 2 MB.</div>
          <label id="pImgRemoveLbl" style="display:none;font-size:12.5px;color:var(--danger);margin-top:6px;cursor:pointer">
            <input type="checkbox" name="remove_image" value="1" id="pImgRemove"> Remove current image
          </label>
        </div>
      </div>
      <div class="grid-2">
        <div class="form-group"><label class="form-label">Name <span class="req">*</span></label><input type="text" name="name" id="pName" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Generic Name</label><input type="text" name="generic_name" id="pGen" class="form-control"></div>
        <div class="form-group"><label class="form-label">SKU</label><input type="text" name="sku" id="pSku" class="form-control"></div>
        <div class="form-group"><label class="form-label">Barcode</label><input type="text" name="barcode" id="pBar" class="form-control"></div>
        <div class="form-group"><label class="form-label">Brand</label><input type="text" name="brand" id="pBrand" class="form-control"></div>
        <div class="form-group"><label class="form-label">Category</label>
          <select name="category_id" id="pCat" class="form-select"><option value="">&mdash;</option>
            <?php foreach($categories as $c): ?><option value="<?=$c['id']?>"><?=esc($c['name'])?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Supplier</label>
          <select name="supplier_id" id="pSup" class="form-select"><option value="">&mdash;</option>
            <?php foreach($suppliers as $s): ?><option value="<?=$s['id']?>"><?=esc($s['name'])?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Dosage Form</label>
          <select name="dosage_form" id="pForm" class="form-select">
            <?php foreach(['tablet','capsule','syrup','suspension','injection','ointment','cream','drops','suppository','patch','powder','lotion','gel','inhaler','other'] as $f): ?>
              <option value="<?=$f?>"><?=ucfirst($f)?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Strength</label><input type="text" name="strength" id="pStr" class="form-control" placeholder="e.g. 500mg"></div>
        <div class="form-group"><label class="form-label">Unit</label><input type="text" name="unit" id="pUnit" class="form-control" value="pc"></div>
        <div class="form-group"><label class="form-label">Cost Price</label><input type="number" name="cost_price" id="pCost" class="form-control" step="0.01" min="0" value="0"></div>
        <div class="form-group"><label class="form-label">Selling Price <span class="req">*</span></label><input type="number" name="selling_price" id="pPrice" class="form-control" step="0.01" min="0" value="0" required></div>
        <div class="form-group"><label class="form-label">Quantity</label><input type="number" name="quantity" id="pQty" class="form-control" min="0" value="0"></div>
        <div class="form-group"><label class="form-label">Min Quantity</label><input type="number" name="min_quantity" id="pMin" class="form-control" min="0" value="10"></div>
      </div>
      <div class="grid-3 mt-3">
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" id="pStat" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option><option value="discontinued">Discontinued</option></select></div>
        <div class="form-group"><label class="form-label"><input type="checkbox" name="requires_rx" id="pRx" value="1"> Requires Prescription (Rx)</label></div>
        <div class="form-group"><label class="form-label"><input type="checkbox" name="is_controlled" id="pCtrl" value="1"> Controlled Substance (S2)</label></div>
      </div>
    </div>
    <div class="modal-ftr"><button type="button" class="btn btn-outline" onclick="closeModal('pModal')">Cancel</button><button type="submit" class="btn btn-primary">Save Product</button></div>
    </form>
  </div>
</div>

<script>
const PROD_BASE = <?= json_encode(BASE_URL) ?>;
function resetProdImg(currentUrl){
  const img = document.getElementById('pImgPreview');
  const ph  = document.getElementById('pImgPlaceholder');
  const rm  = document.getElementById('pImgRemoveLbl');
  document.getElementById('pImgFile').value='';
  document.getElementById('pImgRemove').checked=false;
  if (currentUrl){
    img.src = PROD_BASE + currentUrl;
    img.style.display='block'; ph.style.display='none'; rm.style.display='block';
  } else {
    img.style.display='none'; ph.style.display='grid'; rm.style.display='none';
  }
}
function previewProdImg(input){
  const file = input.files && input.files[0];
  const img = document.getElementById('pImgPreview');
  const ph  = document.getElementById('pImgPlaceholder');
  if (!file) return;
  const url = URL.createObjectURL(file);
  img.src = url; img.style.display='block'; ph.style.display='none';
  document.getElementById('pImgRemove').checked=false;
}
function addProd(){
  document.getElementById('pTitle').innerHTML='<i class="fa-solid fa-plus"></i> Add Product';
  ['pId','pName','pGen','pSku','pBar','pBrand','pStr'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('pId').value='0';
  document.getElementById('pCat').value='';document.getElementById('pSup').value='';
  document.getElementById('pForm').value='tablet';document.getElementById('pUnit').value='pc';
  document.getElementById('pCost').value='0';document.getElementById('pPrice').value='0';
  document.getElementById('pQty').value='0';document.getElementById('pMin').value='10';
  document.getElementById('pStat').value='active';
  document.getElementById('pRx').checked=false;document.getElementById('pCtrl').checked=false;
  resetProdImg(null);
  openModal('pModal');
}
function editProd(p){
  document.getElementById('pTitle').innerHTML='<i class="fa-solid fa-pen"></i> Edit Product';
  const f=(id,v)=>{const el=document.getElementById(id);if(el)el.value=v??''};
  f('pId',p.id);f('pName',p.name);f('pGen',p.generic_name);f('pSku',p.sku);f('pBar',p.barcode);
  f('pBrand',p.brand);f('pCat',p.category_id);f('pSup',p.supplier_id);f('pForm',p.dosage_form);
  f('pStr',p.strength);f('pUnit',p.unit);f('pCost',p.cost_price);f('pPrice',p.selling_price);
  f('pQty',p.quantity);f('pMin',p.min_quantity);f('pStat',p.status);
  document.getElementById('pRx').checked=!!+p.requires_rx;
  document.getElementById('pCtrl').checked=!!+p.is_controlled;
  resetProdImg(p.image || null);
  openModal('pModal');
}
</script>
<?php pageEnd(); ?>
