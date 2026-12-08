<?php
require_once __DIR__ . '/includes/functions.php';
$active = 'evac';
$pageTitle = 'Evacuation Centers';

$q = trim($_GET['q'] ?? '');
$params = [];
$where = "is_active=1";
if ($q !== '') {
    $where .= " AND (barangay LIKE ? OR municipality LIKE ? OR name LIKE ?)";
    $like = "%$q%";
    $params = [$like, $like, $like];
}
$stmt = db()->prepare("SELECT * FROM evacuation_centers WHERE $where ORDER BY municipality, barangay");
$stmt->execute($params);
$centers = $stmt->fetchAll();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<section>
  <div class="container">
    <h1 class="section-title">Evacuation Center Locator</h1>
    <p class="section-sub">Find the nearest evacuation center, its capacity, contact person, and directions.</p>

    <form method="get" class="search-box">
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search barangay, municipality, or center name">
      <button type="submit">Search</button>
    </form>

    <div id="map" style="margin-bottom:24px"></div>

    <div class="grid grid-2">
      <?php if (!$centers): ?>
        <p>No centers found for "<?= e($q) ?>".</p>
      <?php else: foreach ($centers as $c): ?>
        <div class="card">
          <h3><?= e($c['name']) ?></h3>
          <p style="color:var(--dark);margin:6px 0"><strong><?= e($c['barangay']) ?>, <?= e($c['municipality']) ?></strong></p>
          <p><?= e($c['address']) ?></p>
          <p style="margin:8px 0"><strong>Capacity:</strong> <?= (int)$c['capacity'] ?> people</p>
          <p><strong>Contact:</strong> <?= e($c['contact_person']) ?> — <a href="tel:<?= e($c['contact_number']) ?>"><?= e($c['contact_number']) ?></a></p>
          <a class="btn btn-primary" style="margin-top:10px" target="_blank" rel="noopener"
             href="https://www.openstreetmap.org/directions?to=<?= $c['latitude'] ?>,<?= $c['longitude'] ?>">Get directions →</a>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const centers = <?= json_encode(array_map(fn($c)=>[
  'name'=>$c['name'],'lat'=>(float)$c['latitude'],'lng'=>(float)$c['longitude'],
  'addr'=>$c['barangay'].', '.$c['municipality'],'cap'=>(int)$c['capacity']
], $centers)) ?>;
const map = L.map('map').setView([9.75, 124.0], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {attribution:'&copy; OpenStreetMap', maxZoom:19}).addTo(map);
if (navigator.geolocation && centers.length) {
  navigator.geolocation.getCurrentPosition(p => map.setView([p.coords.latitude,p.coords.longitude], 12), ()=>{});
}
centers.forEach(c => {
  L.marker([c.lat,c.lng]).addTo(map).bindPopup(`<strong>${c.name}</strong><br>${c.addr}<br>Capacity: ${c.cap}`);
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>