<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Report an Incident';
$active = 'report';
$success = $error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        $error = 'Invalid session. Please try again.';
    } else {
        $name = trim($_POST['reporter_name'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $barangay = trim($_POST['barangay'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $lat = $_POST['latitude'] ?? null;
        $lng = $_POST['longitude'] ?? null;
        if ($desc === '' || $barangay === '') {
            $error = 'Barangay and description are required.';
        } else {
            $photoPath = null;
            if (!empty($_FILES['photo']['tmp_name'])) {
                $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $dir = __DIR__ . '/uploads';
                    if (!is_dir($dir)) mkdir($dir, 0775, true);
                    $fn = 'incident_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    if (move_uploaded_file($_FILES['photo']['tmp_name'], "$dir/$fn")) {
                        $photoPath = 'uploads/' . $fn;
                    }
                }
            }
            $stmt = db()->prepare("INSERT INTO incident_reports (reporter_name, contact, barangay, description, photo_path, latitude, longitude) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$name,$contact,$barangay,$desc,$photoPath,$lat,$lng]);
            $success = 'Thank you. Your report has been received and will be reviewed by the disaster office.';
        }
    }
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <div class="container">
    <h1 class="section-title">Report an Incident</h1>
    <p class="section-sub">Report a blocked road, flooded area, or other hazard. Include a photo if possible.</p>

    <?php if ($success): ?><div class="flash flash-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>

    <form class="form-card" method="post" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div class="form-group"><label>Your name (optional)</label><input type="text" name="reporter_name" maxlength="100"></div>
      <div class="form-group"><label>Contact number (optional)</label><input type="text" name="contact" maxlength="50"></div>
      <div class="form-group"><label>Barangay *</label><input type="text" name="barangay" required maxlength="100"></div>
      <div class="form-group"><label>Describe the incident *</label><textarea name="description" required placeholder="e.g. Flooded road near the barangay hall, water is knee-deep."></textarea></div>
      <div class="form-group"><label>Photo (optional, JPG/PNG)</label><input type="file" name="photo" accept="image/*"></div>
      <div class="grid grid-2">
        <div class="form-group"><label>Latitude (optional)</label><input type="text" name="latitude" id="lat"></div>
        <div class="form-group"><label>Longitude (optional)</label><input type="text" name="longitude" id="lng"></div>
      </div>
      <button type="button" class="btn btn-ghost" onclick="getLoc()">📍 Use my location</button>
      <button type="submit" class="btn btn-primary" style="margin-left:8px">Submit Report</button>
    </form>
  </div>
</section>
<script>
function getLoc(){
  if (!navigator.geolocation) return alert('Geolocation not supported.');
  navigator.geolocation.getCurrentPosition(p=>{
    document.getElementById('lat').value = p.coords.latitude.toFixed(6);
    document.getElementById('lng').value = p.coords.longitude.toFixed(6);
    alert('Location captured.');
  }, ()=>alert('Could not get your location.'));
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>