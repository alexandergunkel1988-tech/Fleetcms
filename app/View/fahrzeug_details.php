<?php require __DIR__ . '/layout/layout_header.php'; ?>
<style>
.fleet-accordion-nav {
  display: flex; gap: 13px; margin-bottom: 22px; flex-wrap: wrap;
  border-bottom: 2px solid #e2e9f5;
}
.fleet-accordion-btn {
  padding: 7px 18px; border: none; background: #e9f1fb; color: #17457c;
  font-weight: 600; border-radius: 8px 8px 0 0; font-size: 1.03em;
  cursor: pointer; outline: none; transition: background .14s;
  box-shadow: 0 2px 8px #dde7f555;
}
.fleet-accordion-btn.active,
.fleet-accordion-btn:hover { background: #2264f2; color: #fff; }
.fleet-accordion-content { display: none; padding: 0; animation: fadeIn .3s;}
.fleet-accordion-content.active { display: block; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

.fleet-details-outer {
  padding: 0 16px;
}
.fleet-details-titlebar {
  display: flex; align-items: center; gap: 24px;
  justify-content: space-between;
  margin-bottom: 14px;
  flex-wrap: wrap;
}
.fleet-details-title {
  font-size: 2.6rem; color: #2264f2; font-weight: 800; letter-spacing: .03em;
}
.fleet-edit-btn {
  background: #17457c; color: #fff;
  border: none; border-radius: 8px; padding: 8px 22px;
  font-size: 1.03em; font-weight: 700;
  display: inline-flex; align-items: center; gap: 8px;
  text-decoration: none; cursor: pointer; box-shadow: 0 2px 16px #aac8ee13;
  transition: background .14s;
}
.fleet-edit-btn:hover { background: #2264f2; color: #fff; }
.fleet-details-grid {
  display: flex; flex-wrap: wrap; gap: 28px; margin-bottom: 16px;
}
.fleet-card {
  background: #f7faff;
  border: 1.5px solid #dde6f6;
  border-radius: 18px;
  box-shadow: 0 2px 24px #d1e4fa0e;
  padding: 15px 15px 10px 15px;
  flex: 1 1 230px;
  min-width: 220px;
  margin-bottom: 0;
}
.fleet-card legend, .fleet-card .fleet-card-title {
  color: #17457c; font-weight: 700; font-size: 1.19em; margin-bottom: 10px;
}
.fleet-details-list {
  margin: 0; padding: 0; list-style: none;
}
.fleet-details-list li {
  margin-bottom: 9px; font-size: 1.07em;
}
.fleet-details-key {
  color: #3e517e; font-weight: 600;
}
.fleet-details-vin {
  font-size: 1.07em; color: #565e85; font-family: monospace;
}
.fleet-label-status {
  display: inline-block; min-width: 62px; text-align: center;
  font-size: 1em; padding: 2px 10px; border-radius: 7px; font-weight: 700; margin-left: 8px;
}
.label-green { background: #b6f2cc; color: #177e3e; }
.label-orange { background: #fff4c4; color: #b88d00; }
.label-red { background: #ffe4e4; color: #c10000; }
.fleet-img-gallery {
  display: flex; flex-wrap: wrap; gap: 12px; margin-top: 4px;
}
.fleet-img-gallery img {
  max-width: 150px; max-height: 140px; border-radius: 7px; border: 1.2px solid #ccd3e6;
  box-shadow: 0 1px 8px #dde6f633;
}
.fleet-details-timeline {
  padding: 0; margin: 0; list-style: none;
  display: flex; flex-direction: column; gap: 12px;
}
.fleet-timeline-box {
  background: #fff;
  border-left: 5px solid #2264f2;
  border-radius: 9px; box-shadow: 0 2px 14px #dde6f622;
  padding: 8px 10px 8px 10px; margin-bottom: 2px;
}
.fleet-timeline-head {
  font-size: 1em; font-weight: 700; color: #17457c; margin-bottom: 3px;
}
.fleet-timeline-desc {
  color: #2a3e5f; font-size: .99em; margin-bottom: 1px;
}
@media (max-width:900px) {
  .fleet-details-titlebar { flex-direction: column; align-items: flex-start; gap: 10px;}
  .fleet-details-title { font-size: 2rem; }
  .fleet-details-grid { flex-direction: column; gap: 18px;}
}
</style>

<div class="fleet-details-outer">
  <div class="fleet-details-titlebar">
    <div class="fleet-details-title">
      <?= htmlspecialchars($fahrzeug['kennzeichen']) ?> <span style="font-weight:400;font-size:.5em;color:#888;margin-left:8px;"><?= htmlspecialchars($fahrzeug['fahrzeugtyp']) ?></span>
    </div>
    <a href="/fahrzeug/edit/<?= htmlspecialchars($fahrzeug['id']) ?>" class="fleet-edit-btn">
      <i class="bi bi-pencil-square"></i> Bearbeiten
    </a>
  </div>
  
  <!-- Accordion Navigation -->
  <div class="fleet-accordion-nav" id="fleetAccordionNav">
    <button class="fleet-accordion-btn active" data-target="daten">Fahrzeugdaten</button>
    <button class="fleet-accordion-btn" data-target="bilder">Bilder / Zustand</button>
	<button class="fleet-accordion-btn" data-target="inventar">Inventar</button>
    <button class="fleet-accordion-btn" data-target="wartung">Wartung</button>
    <button class="fleet-accordion-btn" data-target="fahrer">Fahrerhistorie</button>
    <button class="fleet-accordion-btn" data-target="eventlog">Änderungshistorie</button>
  </div>

  <!-- Accordion Inhalte -->
  <div id="daten" class="fleet-accordion-content active">
  <div class="fleet-details-grid">

    <!-- Allgemeine Infos -->
    <div class="fleet-card">
      <div class="fleet-card-title">Fahrzeugdaten</div>
      <ul class="fleet-details-list">
        <li><span class="fleet-details-key">Typ:</span> <?= htmlspecialchars($fahrzeug['fahrzeugtyp']) ?></li>
        <li><span class="fleet-details-key">Tankkarte:</span> <?= htmlspecialchars($fahrzeug['fz_tankkarte']) ?>
          <?php if ($fahrzeug['fahrzeugart'] !== 'H'): ?>
            <span class="tooltip-container">
              <i class="bi bi-info-circle" style="color:#17457c;" title="Pin: <?= htmlspecialchars($fahrzeug['fz_tk_pin']) ?>"></i>
            </span>
          <?php endif; ?>
        </li>
        <li><span class="fleet-details-key">VIN:</span> <span class="fleet-details-vin"><?= htmlspecialchars($fahrzeug['vin']) ?></span></li>
        <li><span class="fleet-details-key">Fahrzeugschein:</span>
          <?php
            if (file_exists("uploads/zulassung/".$fahrzeug['kennzeichen'].".jpg")) {
              echo '(<a data-fancybox="gallery" href="/uploads/zulassung/'.$fahrzeug["kennzeichen"].'.jpg">Anzeigen</a>)'; 
            } else {
              echo 'Nicht hinterlegt.'; 
            }
          ?>
        </li>
      </ul>
    </div>

    <!-- Notfall & Ausstattung -->
    <div class="fleet-card">
      <div class="fleet-card-title">Ausstattung & Notfall</div>
      <ul class="fleet-details-list">
        <li><span class="fleet-details-key">Verbandskasten:</span> <?php if (!empty($fahrzeug['fz_vk'])) { echo "<td><span style='color:#1aa33e'>&#10004;</span> (" . htmlspecialchars($fahrzeug['fz_vk']) . ")</td>"; } else { echo "<td><span style='color:#ff0000'>&#10008;</span></td>"; } ?></li>
        <li><span class="fleet-details-key">Warndreieck:</span> <?php if (!empty($fahrzeug['fz_wd'])) { echo "<td><span style='color:#1aa33e'>&#10004;</span></td>"; } else { echo "<td><span style='color:#ff0000'>&#10008;</span></td>"; } ?></li>
        <li><span class="fleet-details-key">Warnwesten:</span> <?php if (!empty($fahrzeug['fz_ww'])) { echo "<td><span style='color:#1aa33e'>&#10004;</span> (" . htmlspecialchars($fahrzeug['fz_ww']) . ")</td>"; } else { echo "<td><span style='color:#ff0000'>&#10008;</span></td>"; } ?></li>
        <li><span class="fleet-details-key">Parkuhr:</span> <?php if (!empty($fahrzeug['fz_pu'])) { echo "<td><span style='color:#1aa33e'>&#10004;</span></td>"; } else { echo "<td><span style='color:#ff0000'>&#10008;</span></td>"; } ?></li>
      </ul>
    </div>

    <!-- QR-Code & Galerie -->
    <div class="fleet-card" style="max-width:230px;text-align:center;align-items:center;justify-content:center;display:flex;flex-direction:column;">
      <div class="fleet-card-title">QR / Fahrzeug-ID</div>
      <img src="/inc/qrcode.php?code=<?= htmlspecialchars($fahrzeug['fz_qr_code']) ?>" style="margin:10px 0; max-height:115px; border: 1px solid #ccd3e6;">
      <div style="font-size:.98em;color:#888;">ID: <?= htmlspecialchars($fahrzeug['fz_qr_code']) ?></div>
    </div>


  </div>
  <!-- Fahrzeug Zustand -->
  <div class="fleet-card" style="margin-bottom:26px;">
    <div class="fleet-card-title">Bemerkungen</div>
    <div style="color:#2a3e5f;font-size:1.08em;"><?= !empty($fahrzeug['bemerkungen']) ? nl2br(htmlspecialchars($fahrzeug['bemerkungen'])) : '<span style="color:#bbb;">Keine Bemerkungen vorhanden.</span>' ?></div>
  </div>
  </div>

  <div id="bilder" class="fleet-accordion-content">
    <div class="fleet-card">
      <div class="fleet-card-title">Fahrzeug Zustand / Bilder</div>
      <div class="fleet-img-gallery">
        <?php if (!empty($bilder)): foreach($bilder as $img): ?>
          <a data-fancybox="fahrzeugbilder" href="<?= BASEURL . '/' . htmlspecialchars($img); ?>">
            <img src="<?= BASEURL . '/' . htmlspecialchars($img); ?>" alt="Bild">
          </a>
        <?php endforeach; else: ?>
          <span style="color:#bbb;">Keine Bilder vorhanden.</span>
        <?php endif; ?>
      </div>
    </div>
  </div>

<div id="inventar" class="fleet-accordion-content">
  <div class="fleet-card">
    <div class="fleet-card-title">Fahrzeuginventar</div>
    <?php if (!empty($fahrzeugInventar)): ?>
      <div style="overflow-x:auto;">
      <table class="inv-table" style="min-width:600px;">
        <thead>
          <tr>
            <th>Inventar</th>
            <th>Kategorie</th>
            <th>S/N</th>
            <th>DGVU-Prüfung</th>
            <th>Bemerkung</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($fahrzeugInventar as $inv): ?>
            <tr>
              <td><?= htmlspecialchars($inv['geraete']) ?></td>
              <td><?= htmlspecialchars($inv['kategorie']) ?></td>
              <td><?= htmlspecialchars($inv['seriennummer']) ?></td>
              <td><?= htmlspecialchars($inv['dguv']) ?></td>
              <td><?= htmlspecialchars($inv['bemerkung']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>
    <?php else: ?>
      <div style="color:#888;">Kein Inventar zugewiesen.</div>
    <?php endif; ?>
  </div>
</div>
	

  <div id="eventlog" class="fleet-accordion-content">
    <?php if (!empty($eventlogs)): ?>
    <div class="fleet-card">
      <div class="fleet-card-title">Änderungshistorie / Eventlog</div>
      <ul class="fleet-details-timeline" style="max-height:280px;overflow-y:auto;">
        <?php foreach ($eventlogs as $log): ?>
          <li class="fleet-timeline-box" style="border-left:4px solid #888;">
            <div style="font-size:1em;">
              <b><?= htmlspecialchars($log['event_type']) ?></b>
              <span style="color:#bbb;font-size:.95em;">
                (<?= date('d.m.Y H:i', strtotime($log['event_time'])) ?>)
                <?php if ($log['username']): ?>
                  von <b><?= htmlspecialchars($log['username']) ?></b>
                <?php endif; ?>
              </span>
            </div>
            <?php if (!empty($log['details'])): ?>
              <div style="color:#375;">
                <?php
                $fieldLabels = [
                  'fahrer' 	=> 'Fahrer',  'fahrzeugart' => 'Fahrzeugart',
                  'last_service' => 'Letzter Service', 'fz_km' => 'Kilometerstand',
                  'fz_hu' => 'TÜV Termin', 'fz_uvv' => 'UVV', 'fz_vk' => 'Verbandskasten',
                  'fz_wd' => 'Warndreieck', 'fz_ww' => 'Warnweste', 'fz_pu' => 'Parkuhr',
                  'fz_tankkarte' => 'Tankkarte','fz_tk_pin' => 'Tankkarten Pin','fz_radio_code' => 'Radio-Code',
                  'bemerkungen' => 'Bemerkungen',
                ];
                $details = json_decode($log['details'], true);
                if (is_array($details)) {
                  foreach ($details as $feld => $wert) {
                    if (is_array($wert) && isset($wert['alt']) && isset($wert['neu'])) {
                      echo "<b>".($fieldLabels[$feld]??$feld).":</b> <span style='color:#b22'>" . htmlspecialchars($wert['alt']) . "</span> &rarr; <span style='color:#298'>" . htmlspecialchars($wert['neu']) . "</span><br>";
                    } else {
                      echo "<b>$feld:</b> " . htmlspecialchars($wert) . "<br>";
                    }
                  }
                } else {
                  echo nl2br(htmlspecialchars($log['details']));
                }
                ?>
              </div>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php else: ?>
      <div class="fleet-card"><span style="color:#bbb;">Keine Events protokolliert.</span></div>
    <?php endif; ?>
  </div>

  <div id="wartung" class="fleet-accordion-content">
    <div class="fleet-card">
      <div class="fleet-card-title" style="margin-bottom:10px;">Wartungshistorie 
        <a data-fancybox data-src="#uploadWerkstatt" href="javascript:;" class="fleet-edit-btn" style="margin-top:5px;padding:3px 5px;font-size:0.97em;"><i class="bi bi-plus"></i></a>	  
      </div>
      <ul class="fleet-details-timeline">
        <?php if (!empty($wartungen)): foreach ($wartungen as $wartung): ?>
        <li class="fleet-timeline-box">
          <div class="fleet-timeline-head"><?= htmlspecialchars($wartung['wartungs_datum']) ?> –
            <?= htmlspecialchars($wartung['wartungsart']) ?> 
            <span style="font-size:.98em;font-weight:400;color:#444;">bei <?= htmlspecialchars(werkstatt_name($pdo, $wartung['werkstatt_id'])) ?></span>
          </div>
          <div class="fleet-timeline-desc"><?= nl2br(htmlspecialchars($wartung['beschreibung'])) ?></div>
          <div style="color:#888;font-size:.95em;">KM: <?= htmlspecialchars($wartung['kilometerstand']) ?></div>
        </li>
        <?php endforeach; else: ?>
          <li class="fleet-timeline-box" style="background:#f6f8fa;color:#aaa;">Keine Wartungseinträge</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>

<div id="fahrer" class="fleet-accordion-content">
  <div class="fleet-card">
    <div class="fleet-card-title" style="margin-bottom:10px;">Fahrerhistorie
      <a data-fancybox data-src="#uploadFahrerwechsel" href="javascript:;" class="fleet-edit-btn" style="margin-top:5px;padding:3px 5px;font-size:0.97em;">
        <i class="bi bi-plus"></i>
      </a>	  
    </div>
    <ul class="fleet-details-timeline">
      <?php if (!empty($fahrerHistory)): foreach ($fahrerHistory as $driver): ?>
        <li class="fleet-timeline-box" style="border-left:3px solid #bbb;padding:10px 12px;">
          <div class="fleet-timeline-head">
            <?= htmlspecialchars(date("d.m.Y", strtotime($driver['dr_datum']))) ?>
            <span style="color:#2264f2;font-size:.92em;font-weight:400;margin-left:9px;">
              <?= htmlspecialchars($driver['dr_name']) ?>
            </span>
          </div>
          <div style="font-size:.99em;color:#2a3e5f;">
            KM: <?= htmlspecialchars($driver['dr_kmstand']) ?>
          </div>
          
          <?php if (!empty($driver['dr_bemerkung'])): ?>
            <div style="margin-top:4px;color:#555;font-size:.95em;">
              <i class="bi bi-chat-left-text" style="color:#888;margin-right:4px;"></i>
              <?= nl2br(htmlspecialchars($driver['dr_bemerkung'])) ?>
            </div>
          <?php endif; ?>
        </li>
      <?php endforeach; else: ?>
        <li class="fleet-timeline-box" style="background:#f6f8fa;color:#aaa;">Keine Fahrerwechsel eingetragen</li>
      <?php endif; ?>
    </ul>
  </div>
</div>

</div>

<!-- Fancybox Modal wie gehabt: -->
<div style="display:none;max-width:420px;" id="uploadWerkstatt">
  <div style="padding:22px 18px;">
    <h2 style="text-align:center;font-size:1.4em;margin-bottom:18px;">
      <i class="bi bi-tools"></i> Werkstattbesuch eintragen
    </h2>
    <form action="/fahrzeug/werkstattbesuch/<?= (int)$fahrzeug['id'] ?>" method="post" autocomplete="off">
      <div style="margin-bottom:14px;">
        <label>Datum des Besuchs:</label>
        <input type="date" name="werkstatt_datum" class="form-control" required style="width:100%;">
      </div>
      <div style="margin-bottom:14px;">
        <label>Werkstatt:</label>
        <select name="werkstatt_id" class="form-control" required style="width:100%;">
          <option value="">Bitte wählen…</option>
          <?php foreach ($werkstaetten as $ws): ?>
            <option value="<?= (int)$ws['werkstatt_id'] ?>"><?= htmlspecialchars($ws['werkstatt_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="margin-bottom:14px;">
        <label>Art des Besuchs:</label>
        <input type="text" name="besuchsart" maxlength="80" class="form-control" style="width:100%;" placeholder="z.B. Inspektion, Reparatur, Reifenwechsel">
      </div>
      <div style="margin-bottom:14px;">
        <label>Kilometerstand:</label>
        <input type="number" name="kilometerstand" min="0" class="form-control" style="width:100%;">
      </div>
      <div style="margin-bottom:18px;">
        <label>Bemerkung:</label>
        <textarea name="beschreibung" rows="3" class="form-control" style="width:100%;"></textarea>
      </div>
      <div style="text-align:center;">
        <button type="submit" class="fleet-edit-btn"><i class="bi bi-save"></i> Speichern</button>
      </div>
    </form>
  </div>
</div>

<!-- Fancybox Modal: Fahrerwechsel -->
<div style="display:none;max-width:420px;" id="uploadFahrerwechsel">
  <div style="padding:22px 18px;">
    <h2 style="text-align:center;font-size:1.4em;margin-bottom:18px;">
      <i class="bi bi-person-arrows"></i> Fahrerwechsel eintragen
    </h2>
    <form action="/fahrzeug/fahrerwechsel/<?= (int)$fahrzeug['id'] ?>" method="post" autocomplete="off">
      
      <div style="margin-bottom:14px;">
        <label>Datum des Fahrerwechsels:</label>
        <input type="date" name="dr_datum" class="form-control" required style="width:100%;">
      </div>

      <div style="margin-bottom:14px;">
        <label>Neuer Fahrer:</label>
        <input type="text" name="dr_name" class="form-control" required style="width:100%;" placeholder="Name des Fahrers">
      </div>

      <div style="margin-bottom:14px;">
        <label>Kilometerstand beim Wechsel:</label>
        <input type="number" name="dr_kmstand" min="0" class="form-control" style="width:100%;" required>
      </div>

      <div style="margin-bottom:14px;">
        <label>Bemerkung (optional):</label>
        <textarea name="dr_bemerkung" rows="3" class="form-control" style="width:100%;"></textarea>
      </div>

      <div style="text-align:center;">
        <button type="submit" class="fleet-edit-btn">
          <i class="bi bi-save"></i> Speichern
        </button>
      </div>
    </form>
  </div>
</div>



<script>
// Accordion Logik (nur Vanilla JS)
document.querySelectorAll('.fleet-accordion-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.fleet-accordion-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.fleet-accordion-content').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(btn.dataset.target).classList.add('active');
  });
});
</script>

<?php require __DIR__ . '/layout/layout_footer.php'; ?>
