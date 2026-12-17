<?php
require_once __DIR__ . '/app/bootstrap.php';

$profile = homepage_profile();
$pageTitle = 'Blog - Raihan Wijayaputra';
$metaDescription = 'Catatan belajar coding, project, dan aktivitas Raihan Wijayaputra.';
require APP_PATH . '/includes/public-head.php';
require APP_PATH . '/includes/public-nav.php';
?>
<main id="main-content">
<section class="page-hero">
  <div class="hero-grid-bg"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">&gt; /blog</div>
    <h1 class="hero-name"><span class="glitch" data-text="BLOG">BLOG</span><br>NOTES</h1>
    <p class="about-bio">Fitur blog/catatan belajar sudah disiapkan di database dan akan menjadi bagian versi berikutnya.</p>
    <div class="hero-cta">
      <a href="<?= e(app_url('index.php')) ?>" class="btn btn-primary">BACK_HOME</a>
    </div>
  </div>
</section>
</main>
<script src="<?= e(asset_url('js/app.js')) ?>"></script>
<?php require APP_PATH . '/includes/public-footer.php'; ?>
