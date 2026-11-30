<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('guest_gallery_session');
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS'])]);
    session_start();
}
define('APP_ROOT', dirname(__DIR__));
define('APP_URL', rtrim(getenv('APP_URL') ?: '/Guest-Gallery', '/'));
require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/includes/functions.php';
