<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Manage Evacuation Centers';
$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf'] ?? '')) {
    if (($_POST['action'] ?? '') === 'add') {
        $stmt = db()->prepare("INSERT INTO evacuation_centers (name,barangay,municipality,address,capacity,contact_person,contact_number,latitude,longitude) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            trim($_POST['name']), trim($_POST['barangay']), trim($_POST['municipality']),
            trim($_POST['address']), (int)$_POST['capacity'], trim($_POST['contact_person']),
            trim($_POST['contact_number']), (float)$_POST['latitude'], (float)$_POST['longitude']
        ]);
        $msg = 'Center added.';
    } elseif (($_POST['action'] ?? '') === 'delete') {
        db()->prepare("UPDATE evacuation_centers SET is_active=0 WHERE id=?")->execute([(int)$_POST['id']]);
        $msg = 'Center deactivated.';
    }
}
$centers = db()->query("SELECT * FROM evacuation_centers WHERE is_active=1 ORDER BY municipality")->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<section>
  <div class="container">
    <p><a href="index.php">← Back to dashboard</a></p>
    <h1 class="section-title">Manage Evacuation Centers</h1>
    <?php if ($msg): ?><div class="flash flash-success"><?= e($msg) ?></div><?php endif; ?>

    <div class="table-wrap" style="margin-bottom:32px">
      <table>
        <thead><tr><th>Name</th><th>Barangay</th><th>Municipality</th><th>Capacity</th><th>Contact</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($centers as $c): ?>
            <tr>
              <td><?= e($c['name']) ?></td>
              <td><?= e($c['barangay']) ?></td>
              <td><?= e($c['municipality']) ?></td>
              <td><?= (int)$c['capacity'] ?></td>
              <td><?= e($c['contact_person']) ?> · <?= e($c['contact_number']) ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Deactivate?')" style="display:inline">
                  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                  <button class="btn btn-ghost" style="padding:4px 10px;font-size:12px">Deactivate</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <h2 style="font-size:22px">Add new center</h2>
    <form class="form-card" method="post" style="max-width:100%">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="action" value="add">
      <div class="grid grid-2">
        <div class="form-group"><label>Name *</label><input name="name" required></div>
        <div class="form-group"><label>Barangay *</label><input name="barangay" required></div>
        <div class="form-group"><label>Municipality *</label><input name="municipality" required></div>
        <div class="form-group"><label>Address</label><input name="address"></div>
        <div class="form-group"><label>Capacity</label><input type="number" name="capacity" value="100"></div>
        <div class="form-group"><label>Contact person</label><input name="contact_person"></div>
        <div class="form-group"><label>Contact number</label><input name="contact_number"></div>
        <div class="form-group"><label>Latitude</label><input name="latitude" value="9.65"></div>
        <div class="form-group"><label>Longitude</label><input name="longitude" value="123.85"></div>
      </div>
      <button class="btn btn-primary">Add center</button>
    </form>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>