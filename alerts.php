<?php
require_once __DIR__ . '/includes/functions.php';
$active = 'alerts';
$pageTitle = 'Alerts & Advisories';

$cat = $_GET['category'] ?? '';
$where = "is_active=1";
$params = [];
if ($cat) { $where .= " AND category=?"; $params[] = $cat; }
$stmt = db()->prepare("SELECT * FROM alerts WHERE $where ORDER BY posted_at DESC");
$stmt->execute($params);
$alerts = $stmt->fetchAll();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <div class="container">
    <h1 class="section-title">Alerts & Advisories</h1>
    <p class="section-sub">Live advisories from PAGASA, PHIVOLCS, NDRRMC, and local disaster offices. Always confirm with the official source.</p>

    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px">
      <a href="alerts.php" class="btn <?= !$cat?'btn-primary':'btn-ghost' ?>">All</a>
      <?php foreach (['typhoon','flood','earthquake','tsunami','landslide'] as $c): ?>
        <a href="?category=<?= $c ?>" class="btn <?= $cat==$c?'btn-primary':'btn-ghost' ?>"><?= category_icon($c) ?> <?= ucfirst($c) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (!$alerts): ?>
      <p>No alerts in this category.</p>
    <?php else: foreach ($alerts as $a): ?>
      <article class="alert-item">
        <div class="icon"><?= category_icon($a['category']) ?></div>
        <div style="flex:1">
          <h4 style="margin:0 0 6px"><?= e($a['title']) ?> <?= severity_badge($a['severity']) ?></h4>
          <p style="margin:0 0 8px"><?= nl2br(e($a['content'])) ?></p>
          <div class="meta">
            Source: <strong><?= e($a['source']) ?></strong> ·
            Posted <?= time_ago($a['posted_at']) ?> (<?= date('M j, Y g:i A', strtotime($a['posted_at'])) ?>) ·
            Category: <?= e(ucfirst($a['category'])) ?>
            <?php if ($a['barangay']): ?> · Area: <?= e($a['barangay']) ?><?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>