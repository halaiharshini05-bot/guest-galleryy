<?php
require_once __DIR__.'/../config/bootstrap.php';visitor_required();$id=(int)($_GET['id']??0);$s=db()->prepare('SELECT * FROM photos WHERE id=? AND visitor_id=?');$s->execute([$id,$_SESSION['visitor_id']]);$p=$s->fetch();if(!$p){http_response_code(404);exit('Photo not found.');}
try{$path=safe_photo_path($p['stored_path']);}catch(Throwable $e){http_response_code(404);exit('Photo unavailable.');}
header('Content-Type: '.$p['mime_type']);header('Content-Length: '.filesize($path));header('X-Content-Type-Options: nosniff');readfile($path);
