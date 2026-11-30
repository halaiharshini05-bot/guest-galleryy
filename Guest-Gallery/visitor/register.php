<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle='New visitor registration';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $name=trim($_POST['name']??''); $pin=$_POST['pin']??''; $public=isset($_POST['public_display'])?1:0; $reuse=isset($_POST['show_previous'])?1:0;
    $errors=[];
    if ($name==='' || mb_strlen($name)>100) $errors[]='Enter a name (maximum 100 characters).';
    if (!preg_match('/^\d{4}$/',(string)$pin)) $errors[]='Choose a 4-digit PIN.';
    if (!$public) $errors[]='Public-display consent is required to show photos on the shared screen. You can still create an account without public display only if you change the consent requirement in the project policy.';
    if (!$errors) {
        $code=new_visitor_code();
        $s=db()->prepare('INSERT INTO visitors(visitor_code,name,pin_hash,show_previous,created_at) VALUES(?,?,?,?,NOW())');
        $s->execute([$code,$name,password_hash($pin,PASSWORD_DEFAULT),$reuse]);
        $id=(int)db()->lastInsertId();
        db()->prepare('INSERT INTO consents(visitor_id,public_display,show_previous,consented_at) VALUES(?,?,?,NOW())')->execute([$id,$public,$reuse]);
        session_regenerate_id(true); $_SESSION['visitor_id']=$id;
        $_SESSION['new_visitor_code']=$code;
        redirect('visitor/welcome.php');
    }
}
require APP_ROOT . '/includes/header.php';
?>
<div class="form-shell"><div class="form-heading"><span class="eyebrow">WELCOME</span><h1>Create your visitor gallery</h1><p>Register once, then use your Visitor ID and PIN on future visits.</p></div>
<?php if(!empty($errors)): ?><div class="alert error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<form method="post" class="panel form-card"><?= csrf_field() ?>
<label>Your name<input name="name" maxlength="100" required value="<?= e($_POST['name']??'') ?>" placeholder="Enter your name"></label>
<label>Create a 4-digit PIN<input name="pin" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" required placeholder="••••"></label>
<div class="consent-box"><label class="check"><input type="checkbox" name="public_display" required <?= isset($_POST['public_display'])?'checked':'' ?>> I agree that the photos I upload may appear on the shared Guest Gallery display.</label>
<label class="check"><input type="checkbox" name="show_previous" <?= isset($_POST['show_previous'])?'checked':'' ?>> I want my previous photos included when I return.</label></div>
<p class="small muted">Your PIN is stored as a secure hash. You can request photo deletion from your gallery.</p>
<button class="btn btn-primary full">Create my gallery</button></form></div>
<?php require APP_ROOT . '/includes/footer.php'; ?>
