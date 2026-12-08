<?php
require_once __DIR__ . '/includes/functions.php';
$active = 'home';
$pageTitle = 'Home';

$alerts = db()->query("SELECT * FROM alerts WHERE is_active=1 ORDER BY posted_at DESC LIMIT 3")->fetchAll();
$topAlert = $alerts[0] ?? null;
$hotlines = db()->query("SELECT * FROM hotlines WHERE is_active=1 ORDER BY category LIMIT 6")->fetchAll();
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<?php if ($topAlert && in_array($topAlert['severity'], ['critical','warning'])): ?>
<div class="alert-banner alert-<?= e($topAlert['severity']) ?>">
  <?= category_icon($topAlert['category']) ?> <?= e($topAlert['title']) ?> — <?= e($topAlert['source']) ?> · <?= time_ago($topAlert['posted_at']) ?>
  <a href="<?= BASE_URL ?>alerts.php" style="color:inherit;text-decoration:underline;margin-left:10px">View all →</a>
</div>
<?php endif; ?>

<section class="hero">
  <div class="container">
    <h1>Be ready before disaster strikes.</h1>
    <p>Latest alerts, evacuation centers, hotlines, and preparedness guides for Bohol — all in one place. Built to support PAGASA, PHIVOLCS, and local LGU advisories.</p>
    <form class="search-box" onsubmit="return goSearch(event)">
      <input id="homeSearch" type="text" placeholder="Search your barangay or municipality (e.g. Tagbilaran)">
      <button type="submit">Search</button>
    </form>
    <div class="hero-actions">
      <a href="<?= BASE_URL ?>hotlines.php" class="btn btn-white">📞 Emergency Hotlines</a>
      <a href="<?= BASE_URL ?>evacuation-centers.php" class="btn btn-outline-white">🏫 Evacuation Centers</a>
      <a href="<?= BASE_URL ?>alerts.php" class="btn btn-outline-white">⚠️ Current Alerts</a>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <h2 class="section-title">What do you need right now?</h2>
    <p class="section-sub">Tap an action to get straight to the information you need.</p>
    <div class="action-grid">
      <a class="action-btn" href="<?= BASE_URL ?>alerts.php"><span class="icon">⚠️</span><strong>View Alerts</strong><span style="color:var(--gray);font-size:13px;margin-top:4px">Typhoon, flood, quake</span></a>
      <a class="action-btn" href="<?= BASE_URL ?>hazard-map.php"><span class="icon">🗺️</span><strong>Hazard Map</strong><span style="color:var(--gray);font-size:13px;margin-top:4px">Flood & landslide risk</span></a>
      <a class="action-btn" href="<?= BASE_URL ?>evacuation-centers.php"><span class="icon">🏫</span><strong>Evacuation Centers</strong><span style="color:var(--gray);font-size:13px;margin-top:4px">Find the nearest one</span></a>
      <a class="action-btn" href="<?= BASE_URL ?>hotlines.php"><span class="icon">📞</span><strong>Hotline Directory</strong><span style="color:var(--gray);font-size:13px;margin-top:4px">Police, fire, hospital</span></a>
      <a class="action-btn" href="<?= BASE_URL ?>be-prepared.php"><span class="icon">🎒</span><strong>Be Prepared</strong><span style="color:var(--gray);font-size:13px;margin-top:4px">Guides & checklists</span></a>
      <a class="action-btn" href="<?= BASE_URL ?>report-incident.php"><span class="icon">📸</span><strong>Report Incident</strong><span style="color:var(--gray);font-size:13px;margin-top:4px">Blocked road, flood</span></a>
      <a class="action-btn" href="<?= BASE_URL ?>subscribe.php"><span class="icon">🔔</span><strong>Subscribe to Alerts</strong><span style="color:var(--gray);font-size:13px;margin-top:4px">Email or SMS</span></a>
      <a class="action-btn" href="<?= BASE_URL ?>news.php"><span class="icon">📰</span><strong>News & Updates</strong><span style="color:var(--gray);font-size:13px;margin-top:4px">Relief drives, drills</span></a>
    </div>
  </div>
</section>

<section style="background:var(--light)">
  <div class="container">
    <h2 class="section-title">Latest advisories</h2>
    <p class="section-sub">Linked or embedded from PAGASA, PHIVOLCS, NDRRMC, and local LGU.</p>
    <?php if (!$alerts): ?>
      <p>No active advisories right now.</p>
    <?php else: foreach ($alerts as $a): ?>
      <div class="alert-item">
        <div class="icon"><?= category_icon($a['category']) ?></div>
        <div style="flex:1">
          <h4><?= e($a['title']) ?> <?= severity_badge($a['severity']) ?></h4>
          <p style="margin:4px 0;color:var(--gray);font-size:14px"><?= e(substr($a['content'],0,180)) ?><?= strlen($a['content'])>180?'…':'' ?></p>
          <div class="meta">Source: <?= e($a['source']) ?> · Posted <?= time_ago($a['posted_at']) ?></div>
        </div>
      </div>
    <?php endforeach; endif; ?>
    <a href="<?= BASE_URL ?>alerts.php" class="btn btn-primary" style="margin-top:8px">View all alerts</a>
  </div>
</section>

<section>
  <div class="container">
    <h2 class="section-title">Emergency hotlines</h2>
    <p class="section-sub">Tap any number to call. In life-threatening emergencies, always dial <strong>911</strong>.</p>
    <div class="grid grid-3">
      <?php foreach ($hotlines as $h): ?>
        <div class="card">
          <h3><?= e($h['agency']) ?></h3>
          <p style="font-size:18px;color:var(--primary);font-weight:700;margin:6px 0"><a href="tel:<?= e(preg_replace('/[^0-9+]/','',$h['phone'])) ?>"><?= e($h['phone']) ?></a></p>
          <p><?= e($h['address']) ?></p>
          <p style="margin-top:8px;font-size:12px;text-transform:uppercase;color:var(--gray)"><?= e($h['category']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <a href="<?= BASE_URL ?>hotlines.php" class="btn btn-primary" style="margin-top:20px">Full directory</a>
  </div>
</section>

<script>window.BASE_URL = '<?= BASE_URL ?>';</script>
<?php include __DIR__ . '/includes/footer.php'; ?>