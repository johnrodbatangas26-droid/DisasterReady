<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'News & Updates';
$active = 'news';
$items = db()->query("SELECT * FROM news ORDER BY posted_at DESC LIMIT 20")->fetchAll();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <div class="container">
    <h1 class="section-title">News & Updates</h1>
    <p class="section-sub">Relief drives, drill schedules, and recovery announcements.</p>
    <?php if (!$items): ?>
      <p>No news yet. Check back soon.</p>
    <?php else: foreach ($items as $n): ?>
      <article class="card" style="margin-bottom:16px">
        <h3><?= e($n['title']) ?></h3>
        <p class="small" style="color:var(--gray);margin-bottom:8px"><?= date('M j, Y', strtotime($n['posted_at'])) ?></p>
        <p style="color:var(--dark)"><?= nl2br(e($n['content'])) ?></p>
      </article>
    <?php endforeach; endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>