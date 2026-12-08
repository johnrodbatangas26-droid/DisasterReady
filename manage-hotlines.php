<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Manage Hotlines';
$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf'] ?? '')) {
    if (($_POST['action'] ?? '') === 'add') {
        $stmt = db()->prepare("INSERT INTO hotlines (agency,category,phone,address) VALUES (?,?,?,?)");
        $stmt->execute([trim($_POST['agency']), $_POST['category'], trim($_POST['phone']), trim($_POST['address'])]);
        $msg = 'Hotline added.';
    } elseif (($_POST['action'] ?? '') === 'delete') {
        db()->prepare("UPDATE hotlines SET is_active=0 WHERE id=?")->execute([(int)$_POST['id']]);
        $msg = 'Hotline deactivated.';
    }
}
$hotlines = db()->query("SELECT * FROM hotlines WHERE is_active=1 ORDER BY category, agency")->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section>
  <div class="container">
    <p><a href="index.php">← Back to dashboard</a></p>
    <h1 class="section-title">Manage Hotlines</h1>
    <?php if ($msg): ?><div class="flash flash-success"><?= e($msg) ?></div><?php endif; ?>

    <div class="table-wrap" style="margin-bottom:32px">
      <table>
        <thead><tr><th>Agency</th><th>Category</th><th>Phone</th><th>Address</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($hotlines as $h): ?>
            <tr>
              <td><?= e($h['agency']) ?></td>
              <td><?= e($h['category']) ?></td>
              <td><?= e($h['phone']) ?></td>
              <td><?= e($h['address']) ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Deactivate?')" style="display:inline">
                  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
                  <button class="btn btn-ghost" style="padding:4px 10px;font-size:12px">Deactivate</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <h2 style="font-size:22px">Add hotline</h2>
    <form class="form-card" method="post" style="max-width:100%">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="action" value="add">
      <div class="grid grid-2">
        <div class="form-group"><label>Agency *</label><input name="agency" required></div>
        <div class="form-group"><label>Category</label>
          <select name="category"><option value="police">Police</option><option value="fire">Fire</option><option value="hospital">Hospital</option><option value="disaster">Disaster</option><option value="utility">Utility</option><option value="other">Other</option></select>
        </div>
        <div class="form-group"><label>Phone *</label><input name="phone" required></div>
        <div class="form-group"><label>Address</label><input name="address"></div>
      </div>
      <button class="btn btn-primary">Add hotline</button>
    </form>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>