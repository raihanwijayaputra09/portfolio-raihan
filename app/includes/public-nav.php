<?php
$profile = $profile ?? homepage_profile();
$status = $profile['availability_status'] ?? 'AVAILABLE_FOR_HIRE';
?>
<nav class="site-nav">
  <a href="<?= e(app_url('index.php')) ?>" class="nav-logo">RW<span>.</span></a>
  <ul class="nav-links">
    <li><a href="<?= e(app_url('index.php#hero')) ?>">Home</a></li>
    <li><a href="<?= e(app_url('index.php#about')) ?>">About</a></li>
    <li><a href="<?= e(app_url('index.php#education')) ?>">Education</a></li>
    <li><a href="<?= e(app_url('index.php#portfolio')) ?>">Projects</a></li>
    <li><a href="<?= e(app_url('index.php#achievements')) ?>">Awards</a></li>
    <li><a href="<?= e(app_url('index.php#contact')) ?>">Contact</a></li>
  </ul>
  <div class="nav-status">
    <div class="status-dot"></div>
    <span><?= e($status) ?></span>
  </div>
</nav>
