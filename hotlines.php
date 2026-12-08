<?php
require_once __DIR__ . '/includes/functions.php';
$active = 'hotlines';
$pageTitle = 'Emergency Hotline Directory';
$hotlines = db()->query("SELECT * FROM hotlines WHERE is_active=1 ORDER BY category, agency")->fetchAll();
$groups = [];
foreach ($hotlines as $h) $groups[$h['category']][] = $h;
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <div class="container">
    <h1 class="section-title">Emergency Hotline Directory</h1>
    <p class="section-sub">Tap any number to call. For national emergencies dial <strong>911</strong>.</p>

    <?php foreach ($groups as $cat => $list): ?>
      <h2 style="text-transform:capitalize;margin-top:32px;font-size:22px"><?= e($cat) ?></h2>
      <div class="table-wrap" style="margin-top:12px">
        <table>
          <thead><tr><th>Agency</th><th>Phone</th><th>Address</th></tr></thead>
          <tbody>
            <?php foreach ($list as $h): ?>
              <tr>
                <td><strong><?= e($h['agency']) ?></strong></td>
                <td><a href="tel:<?= e(preg_replace('/[^0-9+]/','',$h['phone'])) ?>" style="font-weight:700"><?= e($h['phone']) ?></a></td>
                <td><?= e($h['address']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>