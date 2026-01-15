<?php require __DIR__ . '/../layout/layout_header.php'; ?>

<style>
/* --- Gleicher Style wie bei KFZ-Details --- */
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
.fleet-accordion-btn.active, .fleet-accordion-btn:hover { background: #2264f2; color: #fff; }
.fleet-accordion-content { display: none; padding: 0; animation: fadeIn .3s;}
.fleet-accordion-content.active { display: block; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

.fleet-details-outer { padding: 0 16px; }
.fleet-details-titlebar {
  display: flex; align-items: center; gap: 24px; justify-content: space-between;
  margin-bottom: 14px; flex-wrap: wrap;
}
.fleet-details-title {
  font-size: 2.6rem; color: #2264f2; font-weight: 800; letter-spacing: .03em;
}
.fleet-edit-btn {
  background: #17457c; color: #fff; border: none; border-radius: 8px;
  padding: 8px 22px; font-size: 1.03em; font-weight: 700;
  display: inline-flex; align-items: center; gap: 8px;
  text-decoration: none; cursor: pointer; box-shadow: 0 2px 16px #aac8ee13;
  transition: background .14s;
}
.fleet-edit-btn:hover { background: #2264f2; color: #fff; }

.fleet-details-grid {
  display: flex; flex-wrap: wrap; gap: 28px; margin-bottom: 16px;
}
.fleet-card {
  background: #f7faff; border: 1.5px solid #dde6f6; border-radius: 18px;
  box-shadow: 0 2px 24px #d1e4fa0e; padding: 15px 15px 10px 15px;
  flex: 1 1 230px; min-width: 220px; margin-bottom: 0;
}
.fleet-card legend, .fleet-card .fleet-card-title {
  color: #17457c; font-weight: 700; font-size: 1.19em; margin-bottom: 10px;
}
.fleet-details-list { margin: 0; padding: 0; list-style: none; }
.fleet-details-list li { margin-bottom: 9px; font-size: 1.07em; }
.fleet-details-key { color: #3e517e; font-weight: 600; }

.fleet-details-timeline {
  padding: 0; margin: 0; list-style: none; display: flex; flex-direction: column; gap: 12px;
}
.fleet-timeline-box {
  background: #fff; border-left: 5px solid #2264f2;
  border-radius: 9px; box-shadow: 0 2px 14px #dde6f622;
  padding: 8px 10px; margin-bottom: 2px;
}
.fleet-timeline-head { font-size: 1em; font-weight: 700; color: #17457c; margin-bottom: 3px; }
.fleet-timeline-desc { color: #2a3e5f; font-size: .99em; margin-bottom: 1px; }

@media (max-width:900px) {
  .fleet-details-titlebar { flex-direction: column; align-items: flex-start; gap: 10px; }
  .fleet-details-title { font-size: 2rem; }
  .fleet-details-grid { flex-direction: column; gap: 18px; }
}
</style>

<div class="fleet-details-outer">
  <div class="fleet-details-titlebar">
    <div class="fleet-details-title">
      <?= htmlspecialchars($personal['vorname'].' '.$personal['nachname']) ?>
      <span style="font-weight:400;font-size:.5em;color:#888;margin-left:8px;">
        <?= htmlspecialchars($personal['abteilung']) ?>
      </span>
    </div>
    <a href="/personal/edit/<?= (int)$personal['id'] ?>" class="fleet-edit-btn">
      <i class="bi bi-pencil-square"></i> Bearbeiten
    </a>
  </div>

  <!-- Tabs -->
  <div class="fleet-accordion-nav" id="fleetAccordionNav">
    <button class="fleet-accordion-btn active" data-target="stammdaten">Stammdaten</button>
    <button class="fleet-accordion-btn" data-target="dokumente">Dokumente</button>
    <button class="fleet-accordion-btn" data-target="vertraege">Verträge</button>
    <button class="fleet-accordion-btn" data-target="abwesenheiten">Abwesenheiten</button>
    <button class="fleet-accordion-btn" data-target="eventlog">Änderungshistorie</button>
  </div>

  <!-- Inhalte -->
<?php 
$dauer = "-";
if (!empty($personal['eintrittsdatum'])) {
  $start = new DateTime($personal['eintrittsdatum']);
  $ende  = !empty($personal['austrittsdatum']) ? new DateTime($personal['austrittsdatum']) : new DateTime();
  $diff  = $start->diff($ende);
  $dauer = $diff->y . " Jahr(e), " . $diff->m . " Monat(e), " . $diff->d . " Tag(e)";
}
// $dokumente
?>
  <div id="stammdaten" class="fleet-accordion-content active">
    <div class="fleet-details-grid">
      <div class="fleet-card">
        <div class="fleet-card-title">Persönliche Daten</div>
        <ul class="fleet-details-list">
          <li><?= htmlspecialchars($personal['vorname']) ?> <?= htmlspecialchars($personal['nachname']) ?></li>
          <li><?= htmlspecialchars($personal['adress']) ?> <?= htmlspecialchars($personal['hsnr']) ?></li>
          <li><?= htmlspecialchars($personal['plz']) ?> <?= htmlspecialchars($personal['ort']) ?></li>
          <li></li>
          <li><span class="fleet-details-key">Telefon Nr. :</span> <?= htmlspecialchars($personal['telefon']) ?></li>
          <li><span class="fleet-details-key">Geburtsdatum:</span> <?= htmlspecialchars($personal['geburtsdatum']) ?></li>
          <li><span class="fleet-details-key">Im Unternehmen:</span> <?= $dauer ?></li>
        </ul>
      </div>
      <div class="fleet-card">
        <div class="fleet-card-title">Arbeitgeber</div>
        <ul class="fleet-details-list">
          <li><span class="fleet-details-key">Abteilung:</span> <?= htmlspecialchars($personal['abteilung']) ?></li>
          <li><span class="fleet-details-key">Position:</span> <?= htmlspecialchars($personal['position']) ?></li>
          <li><span class="fleet-details-key">Eintrittsdatum:</span> <?= htmlspecialchars($personal['eintrittsdatum']) ?></li>
        </ul>
      </div>
    </div>
  </div>

    <div id="dokumente" class="fleet-accordion-content">
    <div class="fleet-card">
      <div class="fleet-card-title">Dokumente</div>
      <?php if (!empty($dokumente)): ?>
        <ul class="fleet-details-list">
          <?php foreach ($dokumente as $doc): ?>
            <li><a href="/uploads/personal/<?= (int)$personal['id'] ?>/<?= htmlspecialchars($doc['dateiname']) ?>" target="_blank">
              <?= htmlspecialchars($doc['dateiname']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <span style="color:#aaa;">Keine Dokumente vorhanden.</span>
      <?php endif; ?>
    </div>
  </div>
  
  <!-- Fancybox Modal: Dokument hochladen -->
  <div style="display:none;max-width:420px;" id="uploadDokument">
    <div style="padding:22px 18px;">
      <h2 style="text-align:center;font-size:1.3em;margin-bottom:18px;">
        <i class="bi bi-upload"></i> Dokument hochladen
      </h2>
      <form action="/personal/upload_dokument/<?= (int)$personal['id'] ?>" 
            method="post" enctype="multipart/form-data">
        <div style="margin-bottom:14px;">
          <label>Titel:</label>
          <input type="text" name="titel" class="form-control" required>
        </div>
        <div style="margin-bottom:14px;">
          <label>Datei (PDF, JPG, PNG, DOCX):</label>
          <input type="file" name="dokument" class="form-control" required>
        </div>
        <div style="text-align:center;">
          <button type="submit" class="personal-edit-btn">
            <i class="bi bi-save"></i> Hochladen
          </button>
        </div>
      </form>
    </div>
  </div>

  
  <div id="vertraege" class="fleet-accordion-content">
    <div class="fleet-card">
      <div class="fleet-card-title">Verträge</div>
      <?php if (!empty($vertraege)): ?>
        <ul class="fleet-details-list">
          <?php foreach ($vertraege as $vertrag): ?>
            <li><?= htmlspecialchars($vertrag['vertragsart']) ?> (<?= htmlspecialchars($vertrag['beginn']) ?> – <?= htmlspecialchars($vertrag['ende']) ?>)</li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <span style="color:#aaa;">Keine Verträge erfasst.</span>
      <?php endif; ?>
    </div>
  </div>

  <div id="abwesenheiten" class="fleet-accordion-content">
    <div class="fleet-card">
      <div class="fleet-card-title">Abwesenheiten</div>
      <?php if (!empty($abwesenheiten)): ?>
        <ul class="fleet-details-timeline">
          <?php foreach ($abwesenheiten as $abw): ?>
            <li class="fleet-timeline-box">
              <div class="fleet-timeline-head"><?= htmlspecialchars($abw['von']) ?> – <?= htmlspecialchars($abw['bis']) ?></div>
              <div class="fleet-timeline-desc"><?= htmlspecialchars($abw['grund']) ?></div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <span style="color:#aaa;">Keine Abwesenheiten eingetragen.</span>
      <?php endif; ?>
    </div>
  </div>

  <div id="eventlog" class="fleet-accordion-content">
    <div class="fleet-card">
      <div class="fleet-card-title">Änderungshistorie</div>
      <?php if (!empty($eventlogs)): ?>
        <ul class="fleet-details-timeline">
          <?php foreach ($eventlogs as $log): ?>
            <li class="fleet-timeline-box">
              <div class="fleet-timeline-head"><?= htmlspecialchars($log['event_time']) ?> – <?= htmlspecialchars($log['event_type']) ?></div>
              <div class="fleet-timeline-desc"><?= htmlspecialchars($log['details']) ?></div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <span style="color:#aaa;">Keine Events gespeichert.</span>
      <?php endif; ?>
    </div>
  </div>
  
</div>
 <a href="/personal">Zurück zur Liste</a>

<script>
document.querySelectorAll('.fleet-accordion-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.fleet-accordion-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.fleet-accordion-content').forEach(c => c.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(btn.dataset.target).classList.add('active');
  });
});
</script>

<?php require __DIR__ . '/../layout/layout_footer.php'; ?>