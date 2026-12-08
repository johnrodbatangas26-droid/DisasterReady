<?php
require_once __DIR__ . '/includes/functions.php';
$active = 'prep';
$pageTitle = 'Be Prepared';
$type = $_GET['type'] ?? 'typhoon';
$guides = [
  'typhoon' => [
    'title' => 'Typhoon Preparedness',
    'before' => ['Monitor PAGASA advisories daily during typhoon season (June–November).','Prepare a go-bag with 3 days of food, water, medicine, flashlight, and documents.','Secure loose roofing and trim branches.','Identify your nearest evacuation center and route.','Charge phones and power banks.'],
    'during' => ['Stay indoors and away from windows.','Turn off main power and gas if advised.','Listen to radio or official channels for updates.','Do not go outside during the calm eye of the storm.'],
    'after' => ['Watch out for downed power lines and flooded roads.','Boil drinking water if supply may be contaminated.','Report damage to your barangay disaster office.','Help neighbors who need assistance.'],
  ],
  'flood' => [
    'title' => 'Flood Preparedness',
    'before' => ['Know your barangay’s flood risk from the hazard map.','Elevate appliances and important documents.','Prepare a go-bag and keep vehicles fueled.','Clear drainage around your home.'],
    'during' => ['Move to higher ground immediately if told.','Do not walk, swim, or drive through floodwater.','Turn off electricity if water enters your home.'],
    'after' => ['Avoid floodwater — it may be contaminated.','Disinfect areas that were flooded.','Throw away food that touched floodwater.','Document damage for assistance.'],
  ],
  'earthquake' => [
    'title' => 'Earthquake Preparedness',
    'before' => ['Secure shelves, cabinets, and heavy furniture to walls.','Identify safe spots (under sturdy tables, away from windows).','Prepare a go-bag and family emergency plan.','Learn first aid and CPR.'],
    'during' => ['Duck, Cover, and Hold.','If indoors, stay inside; if outdoors, move to an open area.','If driving, pull over away from bridges and power lines.'],
    'after' => ['Expect aftershocks.','Check for injuries and gas leaks.','Do not use elevators.','Listen to PHIVOLCS for tsunami warnings if near the coast.'],
  ],
  'landslide' => [
    'title' => 'Landslide Preparedness',
    'before' => ['Know if your area is landslide-prone.','Watch for new cracks in the ground or tilted trees.','Plant deep-rooted vegetation on slopes.'],
    'during' => ['Evacuate immediately if you hear rumbling or see soil moving.','Move away from the slide path, not across it.'],
    'after' => ['Stay away from the slide area — more slides may follow.','Report to authorities and check for trapped neighbors.'],
  ],
];
$g = $guides[$type] ?? $guides['typhoon'];
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <div class="container">
    <h1 class="section-title">Be Prepared</h1>
    <p class="section-sub">Simple guides for before, during, and after a disaster. Written in plain language.</p>

    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px">
      <?php foreach ($guides as $k => $v): ?>
        <a href="?type=<?= $k ?>" class="btn <?= $type==$k?'btn-primary':'btn-ghost' ?>"><?= category_icon($k) ?> <?= ucfirst($k) ?></a>
      <?php endforeach; ?>
    </div>

    <h2 style="font-size:26px"><?= e($g['title']) ?></h2>
    <div class="grid grid-3" style="margin-top:20px">
      <div class="card"><h3 style="color:var(--primary)">Before</h3><ul><?php foreach ($g['before'] as $i): ?><li><?= e($i) ?></li><?php endforeach; ?></ul></div>
      <div class="card"><h3 style="color:var(--warning)">During</h3><ul><?php foreach ($g['during'] as $i): ?><li><?= e($i) ?></li><?php endforeach; ?></ul></div>
      <div class="card"><h3 style="color:var(--success)">After</h3><ul><?php foreach ($g['after'] as $i): ?><li><?= e($i) ?></li><?php endforeach; ?></ul></div>
    </div>

    <h2 style="font-size:22px;margin-top:40px">Downloadable checklists</h2>
    <div class="grid grid-3" style="margin-top:16px">
      <div class="card"><h3>🎒 Go-Bag Checklist</h3><p>What to pack for 72 hours of survival.</p><button class="btn btn-primary" style="margin-top:10px" onclick="window.print()">Print checklist</button></div>
      <div class="card"><h3>👨‍👩‍👧 Family Emergency Plan</h3><p>Contacts, meeting points, and roles for each family member.</p><button class="btn btn-primary" style="margin-top:10px" onclick="window.print()">Print checklist</button></div>
      <div class="card"><h3>🏫 School Drill Checklist</h3><p>Steps for teachers and students during drills.</p><button class="btn btn-primary" style="margin-top:10px" onclick="window.print()">Print checklist</button></div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>