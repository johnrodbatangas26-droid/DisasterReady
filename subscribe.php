<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Subscribe to Alerts';
$success = $error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) { $error = 'Invalid session.'; }
    else {
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $barangay = trim($_POST['barangay'] ?? '');
        $channel = $_POST['channel'] ?? 'email';
        if (!$barangay || (!$email && !$phone)) {
            $error = 'Please provide your barangay and at least one contact (email or phone).';
        } else {
            $stmt = db()->prepare("INSERT INTO subscribers (email, phone, barangay, channel) VALUES (?,?,?,?)");
            $stmt->execute([$email, $phone, $barangay, $channel]);
            $success = 'You are subscribed. You will receive alerts for ' . $barangay . '.';
        }
    }
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <div class="container">
    <h1 class="section-title">Subscribe to Alerts</h1>
    <p class="section-sub">Get email or SMS notices for your own barangay. Free, and you can unsubscribe anytime.</p>
    <?php if ($success): ?><div class="flash flash-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <form class="form-card" method="post">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div class="form-group"><label>Barangay *</label><input type="text" name="barangay" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email"></div>
      <div class="form-group"><label>Mobile number</label><input type="text" name="phone" placeholder="+63 9XX XXX XXXX"></div>
      <div class="form-group"><label>Preferred channel</label>
        <select name="channel">
          <option value="email">Email</option>
          <option value="sms">SMS</option>
          <option value="both">Both</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Subscribe</button>
    </form>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>