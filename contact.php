<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact / FAQ';
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <div class="container" style="max-width:820px">
    <h1 class="section-title">Contact & FAQ</h1>
    <div class="card" style="margin-bottom:16px"><h3>Reach us</h3><p>📧 <a href="mailto:<?= ADMIN_EMAIL ?>"><?= ADMIN_EMAIL ?></a></p><p>📞 Bohol PDRRMO: (038) 411-0000</p></div>
    <h2 style="font-size:22px;margin-top:24px">Frequently Asked Questions</h2>
    <div class="card" style="margin:12px 0"><h3>Is this site official?</h3><p>No. We aggregate and link to official sources like PAGASA, PHIVOLCS, NDRRMC, and local LGU advisories. Always confirm with the official source.</p></div>
    <div class="card" style="margin:12px 0"><h3>How do I get alerts for my barangay?</h3><p>Go to <a href="<?= BASE_URL ?>subscribe.php">Subscribe to Alerts</a> and enter your barangay and email or mobile number.</p></div>
    <div class="card" style="margin:12px 0"><h3>How do I report an incident?</h3><p>Use the <a href="<?= BASE_URL ?>report-incident.php">Report an Incident</a> page. Include a photo and your location if possible.</p></div>
    <div class="card" style="margin:12px 0"><h3>Is my data safe?</h3><p>Yes. We use SSL, restrict admin access, and never sell personal data. See our <a href="<?= BASE_URL ?>about.php#privacy">Data Privacy Policy</a>.</p></div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>