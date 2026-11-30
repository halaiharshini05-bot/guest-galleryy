<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function url(string $path=''): string { return APP_URL . ($path !== '' ? '/' . ltrim($path, '/') : ''); }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type,'message'=>$message]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf'] ?? '';
        if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
            http_response_code(419); exit('Your form session expired. Please go back and try again.');
        }
    }
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function visitor_required(): void { if (empty($_SESSION['visitor_id'])) redirect('visitor/login.php'); }
function admin_required(): void { if (empty($_SESSION['admin_id'])) redirect('admin/login.php'); }
function visitor_record(): ?array {
    if (empty($_SESSION['visitor_id'])) return null;
    $s = db()->prepare('SELECT * FROM visitors WHERE id=?'); $s->execute([$_SESSION['visitor_id']]); return $s->fetch() ?: null;
}
function new_visitor_code(): string {
    do {
        $code = 'GG-' . strtoupper(bin2hex(random_bytes(3)));
        $s = db()->prepare('SELECT id FROM visitors WHERE visitor_code=?'); $s->execute([$code]);
    } while ($s->fetch());
    return $code;
}
function safe_photo_path(string $stored): string {
    $root = realpath(APP_ROOT . '/uploads');
    $path = realpath(APP_ROOT . '/uploads/' . $stored);
    if (!$root || !$path || !str_starts_with($path, $root . DIRECTORY_SEPARATOR)) {
        throw new RuntimeException('Invalid photo path.');
    }
    return $path;
}
