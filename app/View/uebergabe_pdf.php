<?php require __DIR__ . '/layout/layout_header.php'; ?>
<style>
.pdf-wrap{background:#fff;max-width:900px;margin:20px auto;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 2px 14px #0001;padding:22px}
.hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.h1{font-size:1.6rem;color:#17457c;font-weight:800}
.meta{color:#4a5a7a}
.section{border:1px solid #dbe5f3;border-radius:10px;padding:10px 12px;margin:10px 0}
.section h3{margin:0 0 8px;color:#17457c}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.row{display:flex;gap:10px}
label{min-width:220px;color:#17457c;font-weight:600}
.badge{display:inline-block;padding:2px 8px;border-radius:6px;background:#eaf4ff;color:#17457c;font-weight:700}
.printbar{text-align:right;margin:6px 0 14px}
.btn{background:#2264f2;color:#fff;border:0;border-radius:8px;padding:8px 12px;font-weight:700;text-decoration:none}
table.chk{width:100%;border-collapse:collapse}
table.chk td{padding:6px;border-bottom:1px solid #eef3fb}
@media print {.printbar{display:none}.pdf-wrap{box-shadow:none;border:0;margin:0}}
</style>

<div class="pdf-wrap">
  <div class="hdr">
    <div class="h1">Protokoll KFZ – Zustand / Übergabe</div>
    <div class="meta">Erstellt am: <?= date('d.m.Y H:i') ?></div>
  </div>
  <div class="printbar">
    <a class="btn" href="javascript:window.print()">Drucken / PDF speichern</a>
    <a class="btn" style="background:#17457c" href="/fahrzeug/show/<?= (int)$protocol['fahrzeug_id'] ?>">Zurück zum Fahrzeug</a>
  </div>

  <div class="section">
    <h3>Stammdaten</h3>
    <div class="grid2">
      <div><label>Hersteller / Modell:</label> <?= htmlspecialchars($protocol['hersteller_modell']) ?></div>
      <div><label>Kennzeichen:</label> <span class="badge"><?= htmlspecialchars($protocol['kennzeichen']) ?></span></div>
      <div><label>Von:</label> <?= htmlspecialchars($protocol['von_name']) ?></div>
      <div><label>An:</label> <?= htmlspecialchars($protocol['an_name']) ?></div>
      <div><label>KM-Stand:</label> <?= htmlspecialchars($protocol['km_aktuell']) ?></div>
      <div><label>Uhrzeit:</label> <?= htmlspecialchars(substr((string)$protocol['uhrzeit'],0,5)) ?></div>
      <div><label>Ort:</label> <?= htmlspecialchars($protocol['ort']) ?></div>
      <div><label>Datum:</label> <?= htmlspecialchars($protocol['datum']) ?></div>
    </div>
  </div>

  <div class="section">
    <h3>Erschwerte Übernahme</h3>
    <?php
      $flags = [];
      if ($protocol['erschw_schmutz']) $flags[] = 'Verschmutzung';
      if ($protocol['erschw_regen'])   $flags[] = 'Regen/Nässe';
      if ($protocol['erschw_dunkel'])  $flags[] = 'Dunkelheit';
      if ($protocol['erschw_schnee'])  $flags[] = 'Schnee/Eis';
      echo $flags ? implode(' • ', $flags) : '<span style="color:#999">keine</span>';
    ?>
  </div>

  <div class="section">
    <h3>Außenbeschädigungen (Kürzel B/D/K/R/S)</h3>
    <div><?= nl2br(htmlspecialchars($protocol['aussen_bemerkung'])) ?></div>
  </div>

  <div class="section">
    <h3>Innenbereich</h3>
    <table class="chk">
      <tr><td><b>Vordersitze</b></td><td><?= htmlspecialchars($protocol['vordersitze']) ?> <?= $protocol['vordersitze_bezug']?'(Schonbezüge)':'' ?></td></tr>
      <tr><td><b>Teppichboden</b></td><td><?= htmlspecialchars($protocol['teppichboden']) ?></td></tr>
      <tr><td><b>Dachhimmel</b></td><td><?= htmlspecialchars($protocol['dachhimmel']) ?></td></tr>
      <tr><td><b>Rücksitz(e)</b></td><td><?= htmlspecialchars($protocol['ruecksitze']) ?> <?= $protocol['ruecksitze_bezug']?'(Schonbezüge)':'' ?></td></tr>
      <tr><td><b>Kofferraum</b></td><td><?= htmlspecialchars($protocol['kofferraum']) ?> <?= $protocol['lade_regal']? ' • Regal':'' ?><?= $protocol['lade_verkl']? ' • Verkleidung':'' ?></td></tr>
      <tr><td><b>Innenverkleidung</b></td><td><?= htmlspecialchars($protocol['innenverkl']) ?></td></tr>
      <tr><td><b>Armaturentafel</b></td><td><?= htmlspecialchars($protocol['armaturen']) ?></td></tr>
      <tr><td><b>Mittelkonsole</b></td><td><?= htmlspecialchars($protocol['mittelkonsole']) ?></td></tr>
      <tr><td><b>Allg. Sauberkeit</b></td><td><?= htmlspecialchars($protocol['sauberkeit']) ?></td></tr>
    </table>
  </div>

  <div class="section">
    <h3>Checkliste vorhanden / geprüft i. O.</h3>
    <table class="chk">
      <?php
        $yes = fn($v) => $v ? '✔' : '—';
        $items = [
          'Fzg-Schlüssel' => $protocol['chk_schluessel'],
          'Fahrzeugschein' => $protocol['chk_schein'],
          'Ölstand / Nachfüll-Öl' => $protocol['chk_oel'],
          'Beleuchtung außen' => $protocol['chk_licht'],
          'Außenspiegel' => $protocol['chk_spiegel'],
          'Frontscheibe' => $protocol['chk_frontscheibe'],
          'letzte Inspektion' => $protocol['chk_inspektion'],
          'Fahrtenbuch' => $protocol['chk_fahrtenbuch'],
          'Werkstattübersicht' => $protocol['chk_werkstattue'],
          'Parkuhr' => $protocol['chk_parkuhr'],
          'Eiskratzer' => $protocol['chk_eiskratzer'],
          'Warnweste' => $protocol['chk_warnweste'],
          'Warndreieck' => $protocol['chk_warndreieck'],
          'Diebstahlsicherung' => $protocol['chk_dieb_sich'],
          'Formular Schadenmeldung' => $protocol['chk_formular_schaden'],
          'EU-Unfallbericht (2fach)' => $protocol['chk_unfallbericht'],
          'Hilfsmittel Ladungssicherung' => $protocol['chk_ladungssich'],
        ];
        foreach ($items as $k=>$v) {
          echo "<tr><td>$k</td><td style='width:70px;text-align:center;font-weight:700'>".$yes($v)."</td></tr>";
        }
      ?>
      <tr><td><b>Nächste HU</b></td><td><?= htmlspecialchars($protocol['chk_hu'] ?: '—') ?></td></tr>
      <tr><td><b>Letzte UVV / BGV D29</b></td><td><?= htmlspecialchars($protocol['chk_uvv'] ?: '—') ?></td></tr>
      <tr><td><b>Verbandskasten MHD</b></td><td><?= htmlspecialchars($protocol['chk_vk_mhd'] ?: '—') ?></td></tr>
    </table>
  </div>

  <div class="section">
    <h3>Karten / Nachweise</h3>
    <table class="chk">
      <tr><td>Schlüsselanhänger / Nr.</td><td><?= htmlspecialchars($protocol['key_anhaenger']) ?></td></tr>
      <tr><td>Tankkarte</td><td><?= htmlspecialchars($protocol['tankkarte']) ?></td></tr>
      <tr><td>ATU-Kundenkarte</td><td><?= htmlspecialchars($protocol['atu_karte']) ?></td></tr>
      <tr><td>Führerschein geprüft</td><td><?= $protocol['fuehrerschein_gepr'] ? '✔' : '—' ?></td></tr>
      <tr><td>Fotos vom Fahrzeug erstellt</td><td><?= $protocol['fotos_erstellt'] ? '✔' : '—' ?></td></tr>
      <tr><td>Vereinbarung/Belehrung Dienstwagen</td><td><?= $protocol['dienstwagen_belehr'] ? '✔' : '—' ?></td></tr>
    </table>
  </div>

  <div class="section">
    <h3>Sonstiges / Hinweise</h3>
    <div><?= nl2br(htmlspecialchars($protocol['sonstiges'])) ?></div>
  </div>

  <div class="section">
    <div class="row">
      <div style="flex:1">
        <label>Ort, Datum</label> <?= htmlspecialchars(($protocol['ort']??'').', '.($protocol['datum']??'')) ?>
      </div>
    </div>
    <div class="row" style="margin-top:16px">
      <div style="flex:1"><b>Unterschrift Übergebender</b><div style="height:60px;border-bottom:1px solid #999"></div></div>
      <div style="flex:1"><b>Unterschrift Übernehmender</b><div style="height:60px;border-bottom:1px solid #999"></div></div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/layout/layout_footer.php'; ?>