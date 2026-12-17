<?php
require_once __DIR__ . '/app/bootstrap.php';
http_response_code(500);
$profile = homepage_profile();
$pageTitle = '500 - Raihan Wijayaputra';
$metaDescription = 'Terjadi kesalahan server.';
require APP_PATH . '/includes/public-head.php';
require APP_PATH . '/includes/public-nav.php';
?>
<main id="main-content">
<section class="page-hero">
  <div class="hero-grid-bg"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">&gt; /error/500</div>
    <h1 class="hero-name"><span class="glitch" data-text="500">500</span><br>SERVER ERROR</h1>
    <p class="about-bio">Terjadi kesalahan server. Coba lagi nanti atau cek log aplikasi.</p>
    <div class="hero-cta">
      <a href="<?= e(app_url('index.php')) ?>" class="btn btn-primary">BACK_HOME</a>
    </div>
  </div>
</section>
</main>
<script src="<?= e(asset_url('js/app.js')) ?>"></script>
<?php require APP_PATH . '/includes/public-footer.php'; ?>
