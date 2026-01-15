<?php require __DIR__ . '/../layout/layout_header.php'; ?>

<style>
.personal-section { margin-bottom: 38px; }
.personal-section-title {
  background: #2264f2; color:#fff; font-size:1.2em;
  border-radius: 7px 7px 0 0; padding:8px 16px; margin-bottom:0;
  letter-spacing: .03em;
}
.table-responsive { 
  background: #fff; border-radius: 0 0 7px 7px; 
  padding: 0 1px 5px 1px; 
  box-shadow: 0 2px 10px #dde7f555;
}
.personal-table {
  width:100%; border-collapse: collapse;
}
.personal-table th, .personal-table td {
  padding: 9px 12px;
  border-bottom: 1px solid #e5eaf4;
  font-size: 1em;
}
.personal-table th {
  background:#f4f7fb; color:#17457c; text-align:left;
}
.personal-table tr:hover td { background:#f9fbff; }

.action-icons a {
  margin-right: 8px; text-decoration:none; font-size:1.2em; 
}
.action-icons .view { color:#2264f2; }
.action-icons .edit { color:#f28c1d; }
.action-icons .delete { color:#c62828; }
</style>

<div class="personal-section">
  <div class="personal-section-title">
    Personalakte Übersicht
    <a href="/personal/add" class="btn" style="float:right; background:#fff;color:#2264f2;
      padding:3px 10px;border-radius:6px;font-size:.9em;text-decoration:none;">
      <i class="bi bi-plus-circle"></i> Neuer Mitarbeiter
    </a>
  </div>
  <div class="table-responsive">
    <table class="personal-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Abteilung</th>
          <th>Position</th>
          <th>Eintritt</th>
          <th>Austritt</th>
          <th>Im Unternehmen</th>
          <th>Aktionen</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($personal)): ?>
          <?php foreach ($personal as $p): 
            $dauer = "-";
            if (!empty($p['eintrittsdatum'])) {
              $start = new DateTime($p['eintrittsdatum']);
              $ende  = !empty($p['austrittsdatum']) ? new DateTime($p['austrittsdatum']) : new DateTime();
              $diff  = $start->diff($ende);
              $dauer = $diff->y . " Jahr(e), " . $diff->m . " Monat(e)";
            }
          ?>
            <tr>
              <td><?= htmlspecialchars($p['vorname']." ".$p['nachname']) ?></td>
              <td><?= htmlspecialchars($p['abteilung']) ?></td>
              <td><?= htmlspecialchars($p['position']) ?></td>
              <td><?= $p['eintrittsdatum'] ? date("d.m.Y", strtotime($p['eintrittsdatum'])) : "-" ?></td>
              <td><?= $p['austrittsdatum'] ? date("d.m.Y", strtotime($p['austrittsdatum'])) : "-" ?></td>
              <td><?= $dauer ?></td>
              <td class="action-icons">
                <a class="view" href="/personal/show/<?= (int)$p['id'] ?>" title="Anzeigen">
                  <i class="bi bi-person-badge"></i>
                </a>
                <a class="edit" href="/personal/edit/<?= (int)$p['id'] ?>" title="Bearbeiten">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <a class="delete" href="/personal/delete/<?= (int)$p['id'] ?>" 
                   onclick="return confirm('Mitarbeiter wirklich löschen?')" 
                   title="Löschen">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" style="color:#999;text-align:center;padding:18px;">
              Keine Mitarbeiter eingetragen
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layout/layout_footer.php'; ?>