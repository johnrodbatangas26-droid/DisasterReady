<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Post Advisory';
$success = $error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) $error = 'Invalid session.';
    else {
        $title = trim($_POST['title'] ?? '');
        $cat = $_POST['category'] ?? 'general';
        $sev = $_POST['severity'] ?? 'advisory';
        $content = trim($_POST['content'] ?? '');
        $source = trim($_POST['source'] ?? 'MDRRMO');
        $brgy = trim($_POST['barangay'] ?? '') ?: null;
        if (!$title || !$content) $error = 'Title and content are required.';
        else {
            $stmt = db()->prepare("INSERT INTO alerts (title,category,severity,content,source,barangay,posted_by) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$title,$cat,$sev,$content,$source,$brgy,current_user()['id']]);
            $success = 'Advisory posted.';
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section>
  <div class="container">
    <p><a href="index.php">← Back to dashboard</a></p>
    <h1 class="section-title">Post Advisory</h1>
    <?php if ($success): ?><div class="flash flash-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <form class="form-card" method="post">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div class="form-group"><label>Title *</label><input type="text" name="title" required></div>
      <div class="grid grid-2">
        <div class="form-group"><label>Category</label>
          <select name="category"><option value="typhoon">Typhoon</option><option value="flood">Flood</option><option value="earthquake">Earthquake</option><option value="tsunami">Tsunami</option><option value="landslide">Landslide</option><option value="general">General</option></select>
        </div>
        <div class="form-group"><label>Severity</label>
          <select name="severity"><option value="info">Info</option><option value="advisory" selected>Advisory</option><option value="warning">Warning</option><option value="critical">Critical</option></select>
        </div>
      </div>
      <div class="form-group"><label>Content *</label><textarea name="content" required></textarea></div>
      <div class="grid grid-2">
        <div class="form-group"><label>Source</label><input type="text" name="source" value="MDRRMO"></div>
        <div class="form-group"><label>Barangay (optional)</label><input type="text" name="barangay"></div>
      </div>
      <button type="submit" class="btn btn-primary">Publish</button>
    </form>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>