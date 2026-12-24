<?php
$profile = $profile ?? homepage_profile();
$status = $profile['availability_status'] ?? 'OPEN_TO_OPPORTUNITIES';
?>
<nav class="site-nav" id="siteNav" aria-label="Navigasi utama">
  <a href="<?= e(app_url('index.php#hero')) ?>" class="nav-logo" aria-label="Raihan Wijayaputra - Beranda">RW<span>.</span></a>
  <button class="nav-toggle" id="navToggle" type="button" aria-expanded="false" aria-controls="navLinks" aria-label="Buka menu navigasi">
    <span></span><span></span><span></span>
  </button>
  <ul class="nav-links" id="navLinks">
    <li><a href="<?= e(app_url('index.php#about')) ?>">About</a></li>
    <li><a href="<?= e(app_url('index.php#skills')) ?>">Skills</a></li>
    <li><a href="<?= e(app_url('index.php#education')) ?>">Education</a></li>
    <li><a href="<?= e(app_url('index.php#experience')) ?>">Experience</a></li>
    <li><a href="<?= e(app_url('index.php#portfolio')) ?>">Projects</a></li>
    <li><a href="<?= e(app_url('index.php#achievements')) ?>">Activities</a></li>
    <li><a href="<?= e(app_url('index.php#music')) ?>">Music</a></li>
    <li><a href="<?= e(app_url('index.php#contact')) ?>">Contact</a></li>
  </ul>
  <div class="nav-status">
    <div class="status-dot"></div>
    <span><?= e($status) ?></span>
  </div>
</nav>
