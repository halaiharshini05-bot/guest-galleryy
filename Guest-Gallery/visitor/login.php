<?php
require_once __DIR__.'/../config/bootstrap.php'; $pageTitle='Returning visitor';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$code=strtoupper(trim($_POST['visitor_code']??''));$pin=$_POST['pin']??'';
$s=db()->prepare('SELECT * FROM visitors WHERE visitor_code=?');$s->execute([$code]);$v=$s->fetch();
if($v && password_verify($pin,$v['pin_hash'])){session_regenerate_id(true);$_SESSION['visitor_id']=(int)$v['id'];redirect('visitor/my_photos.php');}
$error='The Visitor ID or PIN is incorrect.';}
require APP_ROOT.'/includes/header.php'; ?>
<div class="form-shell"><div class="form-heading"><span class="eyebrow">WELCOME BACK</span><h1>Open your gallery</h1><p>Enter the Visitor ID and PIN you received during registration.</p></div>
<?php if(isset($error)):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post" class="panel form-card"><?=csrf_field()?><label>Visitor ID<input name="visitor_code" required placeholder="GG-A8K92P" autocomplete="username"></label><label>4-digit PIN<input name="pin" type="password" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" required autocomplete="current-password"></label><button class="btn btn-primary full">Open my gallery</button></form></div>
<?php require APP_ROOT.'/includes/footer.php';?>
