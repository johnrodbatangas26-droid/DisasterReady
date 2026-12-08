<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Incident Reports';
$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf'] ?? '')) {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    if (in_array($status, ['pending','reviewed','resolved'])) {
        db()->prepare("UPDATE incident_reports SET status=? WHERE id=?")->execute([$status, $id]);
        $msg = 'Status updated.';
    }
}
$reports = db()->query("SELECT * FROM incident_reports ORDER BY created_at DESC LIMIT 100")->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section>
  <div class="container">
    <p><a href="index.php">← Back to dashboard</a></p>
    <h1 class="section-title">Incident Reports</h1>
    <?php if ($msg): ?><div class="flash flash-success"><?= e($msg) ?></div><?php endif; ?>

    <?php if (!$reports): ?>
      <p>No reports yet.</p>
    <?php else: foreach ($reports as $r): ?>
      <div class="card" style="margin-bottom:16px">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px">
          <div>
            <h3 style="margin:0 0 4px"><?= e($r['barangay']) ?> — <?= e($r['reporter_name'] ?: 'Anonymous') ?></h3>
            <p class="small" style="color:var(--gray)"><?= date('M j, Y g:i A', strtotime($r['created_at'])) ?> · Contact: <?= e($r['contact'] ?: '—') ?></p>
          </div>
          <span class="px-2 py-1" style="padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;background:<?= $r['status']==='pending'?'#fff3cd':($r['status']==='reviewed'?'#cff4fc':'#d1e7dd') ?>"><?= e($r['status']) ?></span>
        </div>
        <p style="margin:10px 0"><?= nl2br(e($r['description'])) ?></p>
        <?php if ($r['photo_path']): ?><img src="<?= BASE_URL . e($r['photo_path']) ?>" alt="Incident photo" style="max-width:300px;border-radius:8px"><?php endif; ?>
        <?php if ($r['latitude'] && $r['longitude']): ?>
          <p class="small"><a target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat=<?= $r['latitude'] ?>&mlon=<?= $r['longitude'] ?>#map=16/<?= $r['latitude'] ?>/<?= $r['longitude'] ?>">📍 View on map (<?= e($r['latitude']) ?>, <?= e($r['longitude']) ?>)</a></p>
        <?php endif; ?>
        <form method="post" style="margin-top:12px">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <select name="status" onchange="this.form.submit()" style="padding:6px 10px;border:1px solid var(--border);border-radius:6px">
            <option value="pending" <?= $r['status']==='pending'?'selected':'' ?>>Pending</option>
            <option value="reviewed" <?= $r['status']==='reviewed'?'selected':'' ?>>Reviewed</option>
            <option value="resolved" <?= $r['status']==='resolved'?'selected':'' ?>>Resolved</option>
          </select>
        </form>
      </div>
    <?php endforeach; endif; ?>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>