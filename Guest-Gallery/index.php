<?php
require_once __DIR__ . '/config/bootstrap.php';
$pageTitle = 'Guest Gallery';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">EVERY MOMENT MATTERS</span>
    <h1>Every Visitor.<br><span>Every Moment.</span><br>Every Memory.</h1>
    <p>A beautiful shared photo experience. Register, upload your memories and see consented photos come alive on the gallery display.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="<?= e(url('visitor/register.php')) ?>">I'm a new visitor</a>
      <a class="btn btn-light" href="<?= e(url('visitor/login.php')) ?>">Returning visitor</a>
    </div>
  </div>
  <div class="hero-art">
    <div class="photo-card photo-one"><div class="photo-placeholder">✿</div><span>Little moments</span></div>
    <div class="photo-card photo-two"><div class="photo-placeholder">♡</div><span>Beautiful memories</span></div>
    <div class="floating-heart">♡</div>
  </div>
</section>
<section class="feature-grid">
  <article class="feature"><div class="feature-icon">▧</div><h3>Easy photo sharing</h3><p>Upload multiple photos with previews and clear progress feedback.</p></article>
  <article class="feature"><div class="feature-icon">♡</div><h3>Your choice, your privacy</h3><p>Public display and returning-gallery preferences are recorded separately.</p></article>
  <article class="feature"><div class="feature-icon">▣</div><h3>Shared big-screen moments</h3><p>Consented photos appear in the full-screen slideshow automatically.</p></article>
</section>
<section class="display-cta">
  <div><span class="eyebrow">FOR THE BIG SCREEN</span><h2>Open the Guest Gallery display</h2><p>Run the slideshow on a TV or computer browser.</p></div>
  <a class="btn btn-dark" href="<?= e(url('slideshow/display.php')) ?>" target="_blank" rel="noopener">Open slideshow ↗</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
