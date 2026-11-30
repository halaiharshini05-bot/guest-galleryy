<?php
require_once __DIR__.'/../config/bootstrap.php';visitor_required();csrf_check();
$id=(int)($_POST['photo_id']??0);$s=db()->prepare('SELECT id FROM photos WHERE id=? AND visitor_id=?');$s->execute([$id,$_SESSION['visitor_id']]);
if($s->fetch()){db()->prepare("INSERT INTO deletion_requests(photo_id,visitor_id,status,requested_at) VALUES(?,?,'pending',NOW())")->execute([$id,$_SESSION['visitor_id']]);flash('success','Deletion request sent to the administrator.');}else flash('error','Photo not found.');
redirect('visitor/my_photos.php');
