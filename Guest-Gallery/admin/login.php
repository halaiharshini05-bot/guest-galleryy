<?php
require_once __DIR__.'/../config/bootstrap.php';$pageTitle='Admin login';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$u=trim($_POST['username']??'');$p=$_POST['password']??'';$s=db()->prepare('SELECT * FROM admins WHERE username=?');$s->execute([$u]);$a=$s->fetch();
if($a && password_verify($p,$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=(int)$a['id'];redirect('admin/dashboard.php');}$error='Invalid username or password.';}
require APP_ROOT.'/includes/header.php';?>
<div class="form-shell"><div class="form-heading"><span class="eyebrow">MANAGEMENT</span><h1>Admin sign in</h1><p>Manage visitors, photos and the shared display.</p></div><?php if(isset($error)):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post" class="panel form-card"><?=csrf_field()?><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-dark full">Sign in</button><p class="small muted">First time? Create the admin account using <code>admin/create_admin.php</code>.</p></form></div>
<?php require APP_ROOT.'/includes/footer.php';?>
