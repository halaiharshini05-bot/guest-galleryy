<?php
require_once __DIR__ . '/../config/bootstrap.php'; visitor_required();
$code=$_SESSION['new_visitor_code']??null; unset($_SESSION['new_visitor_code']);
$pageTitle='Your Visitor ID'; require APP_ROOT.'/includes/header.php';
?>
<div class="form-shell"><div class="panel success-panel"><div class="success-icon">✓</div><span class="eyebrow">REGISTRATION COMPLETE</span><h1>Your gallery is ready!</h1><p>Save this Visitor ID. You will need it with your PIN next time.</p><div class="visitor-code" id="visitorCode"><?= e($code) ?></div><div class="hero-actions center"><button class="btn btn-primary" onclick="navigator.clipboard.writeText(document.getElementById('visitorCode').textContent)">Copy ID</button><button class="btn btn-light" onclick="downloadId()">Download ID</button></div><a class="btn btn-dark full" href="<?= e(url('visitor/upload.php')) ?>">Continue to upload photos</a></div></div>
<script>function downloadId(){const t='Guest Gallery Visitor ID: '+document.getElementById('visitorCode').textContent;const a=document.createElement('a');a.href=URL.createObjectURL(new Blob([t],{type:'text/plain'}));a.download='guest-gallery-visitor-id.txt';a.click();URL.revokeObjectURL(a.href)}</script>
<?php require APP_ROOT.'/includes/footer.php'; ?>
