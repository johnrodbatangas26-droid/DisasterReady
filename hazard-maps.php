<?php
require_once __DIR__ . '/includes/functions.php';
$active = 'map';
$pageTitle = 'Hazard Map';
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<section>
  <div class="container">
    <h1 class="section-title">Hazard Map</h1>
    <p class="section-sub">Flood, landslide, and storm surge risk areas in Bohol. Click a marker to see details. For official hazard maps, consult PHIVOLCS and your MDRRMO.</p>
    <div id="map"></div>
    <div class="grid grid-3" style="margin-top:24px">
      <div class="card"><h3>🌊 Flood-prone</h3><p>Low-lying coastal barangays in Tagbilaran, Dauis, Baclayon.</p></div>
      <div class="card"><h3>⛰️ Landslide-prone</h3><p>Hilly interior barangays in Carmen, Batuan, Sierra Bullones.</p></div>
      <div class="card"><h3>🌀 Storm surge</h3><p>Coastal areas exposed to typhoon-driven waves.</p></div>
    </div>
  </div>
</section>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const map = L.map('map').setView([9.85, 124.15], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors', maxZoom: 19
}).addTo(map);

const hazards = [
  {name:'Tagbilaran coastal zone', type:'Flood & Storm surge', lat:9.6412, lng:123.8560, risk:'High'},
  {name:'Dauis coastal barangays', type:'Flood & Storm surge', lat:9.6250, lng:123.8600, risk:'High'},
  {name:'Baclayon shoreline', type:'Storm surge', lat:9.6230, lng:123.9160, risk:'Moderate'},
  {name:'Carmen interior', type:'Landslide', lat:9.8240, lng:124.1970, risk:'Moderate'},
  {name:'Batuan hills', type:'Landslide', lat:9.7870, lng:124.1460, risk:'High'},
];
hazards.forEach(h => {
  const color = h.risk==='High' ? '#dc3545' : '#ffc107';
  L.circleMarker([h.lat,h.lng], {radius:10,color:color,fillColor:color,fillOpacity:.6})
    .addTo(map).bindPopup(`<strong>${h.name}</strong><br>Type: ${h.type}<br>Risk: ${h.risk}`);
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>