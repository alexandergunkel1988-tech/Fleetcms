<?php require __DIR__ . '/layout/layout_header.php'; ?>

<style>
.fleet-section { margin-bottom: 38px; }
.fleet-section-title {
  background: #2264f2; color:#fff; font-size:1.2em;
  border-radius: 7px 7px 0 0; padding:8px 16px; margin-bottom:0;
  letter-spacing: .03em;
}
.table-responsive { background: #fff; border-radius: 0 0 7px 7px; padding: 0 1px 5px 1px; }

/* NEU: KM-Stand älter als 7 Tage */
.km-old { color:#ff0000; font-weight:700; }
.km-unknown { color:#008400;}
</style>

<?php
// Alle Fahrzeuge auslesen und nach Art gruppieren:
$statement = $pdo->query("SELECT * FROM flotte ORDER BY fahrzeugart ASC, kennzeichen ASC");
$fahrzeugGruppen = [
  'A' => [], // Auto
  'L' => [], // Lager
  'H' => [], // Hänger
  'T' => [], // Trecker
  'W' => [], // Werkstatt
  'G' => [], // Grünpflege
];
while($row = $statement->fetch()) {
  $fahrzeugGruppen[$row['fahrzeugart']][] = $row;
}

// Namen für die Überschriften:
$arten = [
  'A' => 'Autos',
  'L' => 'Lager',
  'H' => 'Anhänger',
  'T' => 'Trecker',
  'W' => 'Werkstattwagen',
  'G' => 'Grünpflege'
];

foreach ($fahrzeugGruppen as $art => $fahrzeuge):
  if (empty($fahrzeuge)) continue; // Leere Gruppen überspringen
?>
  <div class="fleet-section">
    <div class="fleet-section-title"><?= htmlspecialchars($arten[$art]) ?></div>
    <div class="table-responsive">
      <table class="sortable" style="width: 100%;">
        <thead>
          <tr>
            <th>Kennzeichen</th>
            <th>Fahrer</th>
            <th>Typ</th>
            <th>KM Stand</th>
            <th>TÜV</th>
            <th>UVV</th>
            <th>Verbandskasten</th>
            <th>Warndreieck</th>
            <th>Warnweste</th>
            <th>Parkuhr</th>
            <th>Sonstiges</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($fahrzeuge as $row): 
          $heute = time();
          $tuevDatum = strtotime($row['fz_hu']);
          $tuevFarbe = $tuevDatum < $heute ? '#FF0000' : ($tuevDatum <= strtotime('+2 months') ? '#ff9900' : '#008400');
          $uvvDatum = strtotime($row['fz_uvv']);
          $uvvFarbe = $uvvDatum < $heute ? '#FF0000' : ($uvvDatum <= strtotime('+2 months') ? '#ff9900' : '#008400');

      	  // NEU: KM-Datum prüfen
          $kmDatumTs = !empty($row['fz_km_datum']) ? strtotime($row['fz_km_datum']) : false;
          $siebenTageAlt = strtotime('-7 days', $heute);
          $kmCssClass = '';
          $kmTitle    = 'Stand unbekannt';
          if ($kmDatumTs) {
            $kmTitle = 'Stand: ' . date('d.m.Y', $kmDatumTs);
            if ($kmDatumTs < $siebenTageAlt) {
              $kmCssClass = 'km-old';
            } else {
              $kmCssClass = 'km-unknown';
			}
          } else {
            $kmCssClass = 'km-unknown';
          }
        ?>
          <tr>
            <td><?= htmlspecialchars($row['kennzeichen']) ?></td>
            <td><?= htmlspecialchars($row['fahrer']) ?></td>
            <td><?= htmlspecialchars($row['fahrzeugtyp']) ?></td>
            <td class="<?= $kmCssClass ?>">
              <span class="tooltip-container">
                <i class="bi bi-info-circle" style="color:#17457c;" title="<?= htmlspecialchars($kmTitle) ?>"></i>
              </span>
              <?= htmlspecialchars($row['fz_km']) ?>
            </td>
            <td style="color:<?= $tuevFarbe ?>"><?= date('Y / m', strtotime($row['fz_hu'])) ?></td>
            <td style="color:<?= $uvvFarbe ?>"><?= date('Y / m', strtotime($row['fz_uvv'])) ?></td>
            <?php
		// Verbandskasten prüfen (Datum in fz_vk)
		if (!empty($row['fz_vk'])) {
			$vkDatum = strtotime($row['fz_vk']);
			if ($vkDatum < $heute) { echo "<td><span style='color:#ff0000'>&#10008;</span> (" . htmlspecialchars($row['fz_vk']) . ")</td>"; } else { echo "<td><span style='color:#1aa33e'>&#10004;</span> (" . htmlspecialchars($row['fz_vk']) . ")</td>"; } } else { echo "<td><span style='color:#ff0000'>&#10008;</span></td>"; }			
			
            if (!empty($row['fz_wd'])) { echo "<td><span style='color:#1aa33e'>&#10004;</span></td>"; } else { echo "<td><span style='color:#ff0000'>&#10008;</span></td>"; }
            if (!empty($row['fz_ww'])) { echo "<td><span style='color:#1aa33e'>&#10004;</span> (" . htmlspecialchars($row['fz_ww']) . ")</td>"; } else { echo "<td><span style='color:#ff0000'>&#10008;</span></td>"; }
            if (!empty($row['fz_pu'])) { echo "<td><span style='color:#1aa33e'>&#10004;</span></td>"; } else { echo "<td><span style='color:#ff0000'>&#10008;</span></td>"; }
            ?>
            <td>
              <a href='/fahrzeug/show/<?= (int)$row['id'] ?>' title="Details ansehen">edit</a>
              &nbsp;&nbsp;
              <a href='/uebergabe/form/<?= (int)$row['id'] ?>' title="Fahrzeug �bergabe starten">übergabe</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endforeach; ?>

<?php require __DIR__ . '/layout/layout_footer.php'; ?>
