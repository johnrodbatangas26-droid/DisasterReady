</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <h4>🛡️ DisasterReady</h4>
      <p>A disaster preparedness and alerts portal for Bohol. This site supports, not replaces, official PAGASA, PHIVOLCS, and NDRRMC sources.</p>
    </div>
    <div>
      <h4>Quick Links</h4>
      <ul>
        <li><a href="<?= BASE_URL ?>alerts.php">Current Alerts</a></li>
        <li><a href="<?= BASE_URL ?>evacuation-centers.php">Evacuation Centers</a></li>
        <li><a href="<?= BASE_URL ?>hotlines.php">Emergency Hotlines</a></li>
        <li><a href="<?= BASE_URL ?>be-prepared.php">Preparedness Guides</a></li>
        <li><a href="<?= BASE_URL ?>subscribe.php">Subscribe to Alerts</a></li>
      </ul>
    </div>
    <div>
      <h4>About</h4>
      <ul>
        <li><a href="<?= BASE_URL ?>about.php">About Us</a></li>
        <li><a href="<?= BASE_URL ?>contact.php">Contact / FAQ</a></li>
        <li><a href="<?= BASE_URL ?>login.php">LGU Dashboard</a></li>
      </ul>
    </div>
    <div>
      <h4>Emergency</h4>
      <p class="emergency-big">📞 911</p>
      <p>National Emergency Hotline</p>
      <p class="small">Data sources: PAGASA · PHIVOLCS · NDRRMC · Bohol PDRRMO</p>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      &copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved. | <a href="<?= BASE_URL ?>about.php#privacy">Data Privacy Policy</a>
    </div>
  </div>
</footer>
<script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>