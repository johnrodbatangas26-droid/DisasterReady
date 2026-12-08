<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? SITE_NAME;
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> | <?= SITE_NAME ?></title>
<meta name="description" content="Disaster alerts, evacuation maps, emergency hotlines, and preparedness guides for Bohol. <?= e(SITE_TAGLINE) ?>">
<meta name="theme-color" content="#0d6efd">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a href="<?= BASE_URL ?>index.php" class="brand">
      <span class="brand-icon">🛡️</span>
      <span>
        <strong>DisasterReady</strong>
        <small>Bohol</small>
      </span>
    </a>
    <button class="nav-toggle" aria-label="Toggle menu" onclick="document.getElementById('nav').classList.toggle('open')">☰</button>
    <nav id="nav" class="main-nav">
      <a href="<?= BASE_URL ?>index.php" class="<?= $active=='home'?'active':'' ?>">Home</a>
      <a href="<?= BASE_URL ?>alerts.php" class="<?= $active=='alerts'?'active':'' ?>">Alerts</a>
      <a href="<?= BASE_URL ?>hazard-map.php" class="<?= $active=='map'?'active':'' ?>">Hazard Map</a>
      <a href="<?= BASE_URL ?>evacuation-centers.php" class="<?= $active=='evac'?'active':'' ?>">Evacuation</a>
      <a href="<?= BASE_URL ?>hotlines.php" class="<?= $active=='hotlines'?'active':'' ?>">Hotlines</a>
      <a href="<?= BASE_URL ?>be-prepared.php" class="<?= $active=='prep'?'active':'' ?>">Be Prepared</a>
      <a href="<?= BASE_URL ?>news.php" class="<?= $active=='news'?'active':'' ?>">News</a>
      <a href="<?= BASE_URL ?>report-incident.php" class="btn btn-report <?= $active=='report'?'active':'' ?>">Report Incident</a>
      <?php if (is_logged_in()): ?>
        <a href="<?= BASE_URL ?>admin/index.php" class="btn btn-ghost">Dashboard</a>
        <a href="<?= BASE_URL ?>logout.php" class="btn btn-ghost">Logout</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>login.php" class="btn btn-ghost">LGU Login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main>