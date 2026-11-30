<?php
require_once __DIR__.'/../config/bootstrap.php';header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
$sql="SELECT p.id, CASE WHEN v.public_display=1 THEN v.name ELSE 'Guest' END AS name FROM photos p JOIN visitors v ON v.id=p.visitor_id WHERE p.public_display=1 AND v.public_display=1 ORDER BY p.created_at ASC, p.id ASC";
$rows=db()->query($sql)->fetchAll();echo json_encode(['photos'=>$rows],JSON_UNESCAPED_UNICODE);
