<?php
require_once __DIR__.'/../config/bootstrap.php';
if((int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn()>0){http_response_code(403);exit('An admin account already exists. Remove this setup file from the server.');}
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$u=trim($_POST['username']??'');$p=$_POST['password']??'';
if(strlen($u)<3 || strlen($p)<12){$error='Use a username of at least 3 characters and a password of at least 12 characters.';}
else{db()->prepare('INSERT INTO admins(username,password_hash,created_at) VALUES(?,?,NOW())')->execute([$u,password_hash($p,PASSWORD_DEFAULT)]);echo 'Admin account created. Delete admin/create_admin.php from the server now, then sign in.';exit;}}
$pageTitle='Create admin';require APP_ROOT.'/includes/header.php';?>
<div class="form-shell"><div class="form-heading"><h1>Create first admin</h1><p>One-time setup. Use a strong, unique password.</p></div><?php if(isset($error)):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post" class="panel form-card"><?=csrf_field()?><label>Username<input name="username" required minlength="3"></label><label>Password<input type="password" name="password" required minlength="12"></label><button class="btn btn-primary full">Create admin account</button></form></div><?php require APP_ROOT.'/includes/footer.php';?>
