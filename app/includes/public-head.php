<?php
$pageTitle = $pageTitle ?? 'Raihan Wijayaputra - Portfolio';
$metaDescription = $metaDescription ?? 'Portfolio personal Raihan Wijayaputra, mahasiswa Rekayasa Perangkat Lunak UPI dan aspiring fullstack web developer.';
$canonicalUrl = $canonicalUrl ?? app_url('index.php');
$shareImage = $shareImage ?? asset_url('img/og-cover.svg');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($metaDescription) ?>">
  <meta name="theme-color" content="#0a0a0a">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($metaDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e($canonicalUrl) ?>">
  <meta property="og:image" content="<?= e($shareImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('img/favicon.svg')) ?>">
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Bebas+Neue&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('css/style.css')) ?>">
</head>
<body>
<div class="cursor" id="cursor" aria-hidden="true"></div>
<div class="cursor-ring" id="cursorRing" aria-hidden="true"></div>
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>
