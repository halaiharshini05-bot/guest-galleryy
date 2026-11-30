<?php
require_once __DIR__.'/../config/bootstrap.php'; visitor_required(); $v=visitor_record(); $pageTitle='Upload photos';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$files=$_FILES['photos']??null;$errors=[];$saved=0;
if(!$files || !isset($files['name']) || !is_array($files['name'])) $errors[]='Choose at least one photo.';
else {
$allowed=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];
$dir=APP_ROOT.'/uploads/'.date('Y/m'); if(!is_dir($dir)) mkdir($dir,0750,true);
for($i=0;$i<count($files['name']);$i++){
if($files['error'][$i]===UPLOAD_ERR_NO_FILE) continue;
if($files['error'][$i]!==UPLOAD_ERR_OK){$errors[]='One file could not be uploaded.';continue;}
if($files['size'][$i]>5*1024*1024){$errors[]='Each photo must be 5 MB or smaller.';continue;}
$ext=strtolower(pathinfo($files['name'][$i],PATHINFO_EXTENSION));
if(!isset($allowed[$ext]) || !is_uploaded_file($files['tmp_name'][$i])){$errors[]='Only JPG, JPEG, PNG and WEBP photos are accepted.';continue;}
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($files['tmp_name'][$i]);
if($mime!==$allowed[$ext] || !getimagesize($files['tmp_name'][$i])){$errors[]='A selected file is not a valid image.';continue;}
$stored=date('Y/m').'/'.bin2hex(random_bytes(16)).'.'.$ext;
$dest=APP_ROOT.'/uploads/'.$stored;
if(move_uploaded_file($files['tmp_name'][$i],$dest)){
db()->prepare('INSERT INTO photos(visitor_id,stored_path,original_name,mime_type,file_size,public_display,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$v['id'],$stored,basename($files['name'][$i]),$mime,$files['size'][$i],(int)$v['public_display']]);
$saved++;
}
}
}
if($saved>0) flash('success',$saved.' photo(s) uploaded successfully. They will appear on the shared display if public-display consent is active.');
if($errors) flash('error',implode(' ',$errors));
redirect('visitor/upload.php');
}
require APP_ROOT.'/includes/header.php';?>
<div class="form-shell wide"><div class="form-heading"><span class="eyebrow">YOUR MOMENTS</span><h1>Upload your photos</h1><p>Hello, <?=e($v['name'])?>. Add your photos to your personal gallery.</p></div>
<form method="post" enctype="multipart/form-data" class="panel form-card" id="uploadForm"><?=csrf_field()?><label class="drop-zone" for="photos"><span class="drop-icon">＋</span><strong>Drag photos here or browse</strong><span class="muted small">JPG, JPEG, PNG or WEBP · Maximum 5 MB each</span><input id="photos" type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required></label><div id="preview" class="preview-grid"></div><div class="progress-wrap" hidden><div id="progress" class="progress"></div></div><button class="btn btn-primary full">Upload selected photos</button></form></div>
<script>
const input=document.getElementById('photos'),preview=document.getElementById('preview');
input.addEventListener('change',()=>{preview.innerHTML='';[...input.files].forEach(f=>{const box=document.createElement('div');box.className='preview-item';const img=document.createElement('img');img.src=URL.createObjectURL(f);const cap=document.createElement('span');cap.textContent=f.name;box.append(img,cap);preview.append(box);});});
document.querySelector('.drop-zone').addEventListener('dragover',e=>{e.preventDefault();e.currentTarget.classList.add('dragging')});
document.querySelector('.drop-zone').addEventListener('dragleave',e=>e.currentTarget.classList.remove('dragging'));
document.querySelector('.drop-zone').addEventListener('drop',e=>{e.preventDefault();input.files=e.dataTransfer.files;input.dispatchEvent(new Event('change'));e.currentTarget.classList.remove('dragging')});
</script>
<?php require APP_ROOT.'/includes/footer.php';?>
